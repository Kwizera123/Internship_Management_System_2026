<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InternshipOpportunity;
use App\Models\Organization;

class InternshipOpportunityController extends Controller
{
    public function index(Request $request)
    {
        $query = InternshipOpportunity::with('organization');

        if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        if ($request->filled('eligibility')) {
            $query->where('eligibility', $request->eligibility);
        }

        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }

        if ($request->filled('publication_status')) {
            $query->where('publication_status', $request->publication_status);
        }



        $opportunities = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString(); 

        $organizations = Organization::orderBy('name')->get();

        return view('admin.internship-opportunities', [
            'opportunities' => $opportunities,
            'organizations' => $organizations,
        ]);
    }

        public function create()
            {
                $organizations = Organization::orderBy('name')->get();

                return view('admin.create-internship-opportunity', [
                    'organizations' => $organizations,
                ]);
            }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'organization_id' => 'required|exists:organizations,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'location' => 'required|string|max:255',
                'eligibility' => 'required|in:university,secondary,both',
                'available_positions' => 'required|integer|min:1',
                'application_deadline' => 'required|date|after_or_equal:today',
            ]);

            $validated['approval_status'] = 'pending';
            $validated['publication_status'] = 'draft';
            $validated['submitted_at'] = now();

            InternshipOpportunity::create($validated);

            return redirect()
                ->route('admin.internship-opportunities')
                ->with('success', 'Internship opportunity created successfully.');
                    }

        public function approve(InternshipOpportunity $opportunity)
        {
            $opportunity->update([
                'approval_status' => 'approved',
            ]);

            return redirect()
                ->route('admin.internship-opportunities')
                ->with('success', 'Internship opportunity approved successfully.');
        }

        public function reject(InternshipOpportunity $opportunity)
        {
            $opportunity->update([
                'approval_status' => 'rejected',
            ]);

            return redirect()
                ->route('admin.internship-opportunities')
                ->with('success', 'Internship opportunity rejected successfully.');
        }

    public function publish(InternshipOpportunity $opportunity)
        {
            if ($opportunity->approval_status !== 'approved') {
                return redirect()
                    ->route('admin.internship-opportunities')
                    ->with('error', 'Only approved opportunities can be published.');
            }

            $opportunity->update([
                'publication_status' => 'published',
            ]);

            return redirect()
                ->route('admin.internship-opportunities')
                ->with('success', 'Internship opportunity published successfully.');
        }


        public function close(InternshipOpportunity $opportunity)
        {
            if ($opportunity->publication_status !== 'published') {
                return redirect()
                    ->route('admin.internship-opportunities')
                    ->with('error', 'Only published opportunities can be closed.');
            }

            $opportunity->update([
                'publication_status' => 'closed',
            ]);

            return redirect()
                ->route('admin.internship-opportunities')
                ->with('success', 'Internship opportunity closed successfully.');
        }

}
