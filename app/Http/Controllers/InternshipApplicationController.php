<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InternshipOpportunity;
use App\Models\InternshipApplication;
use Illuminate\Support\Facades\Auth;


class InternshipApplicationController extends Controller
{
    public function index()
        {

            $student = Auth::user()->student;

            $opportunities = InternshipOpportunity::where('approval_status', 'approved');

            $opportunities->with('organization');

            $opportunities->where('publication_status', 'published');

            $opportunities->whereDate('application_deadline', '>=', today());

            $opportunities->whereIn('eligibility', [
            $student->student_type,
            'both'
        ]);

            $opportunities = $opportunities->get();

            return view('student.internship-opportunities', compact('opportunities'));
        }

        public function myApplications()
        {
            $student = Auth::user()->student;

            $applications = InternshipApplication::with([
                'internshipOpportunity.organization',
            ])
                ->where('student_id', $student->id)
                ->latest()
                ->get();

            return view('student.my-applications', compact('applications'));
        }


        public function create(InternshipOpportunity $opportunity)
        {
            return view('student.apply-internship', compact('opportunity'));
        }

      
            public function store(Request $request, InternshipOpportunity $opportunity)
            {
               
                $student = Auth::user()->student;

              
                if (
                    $opportunity->approval_status !== 'approved' ||
                    $opportunity->publication_status !== 'published' ||
                    $opportunity->application_deadline->lt(today()) ||
                    !in_array($opportunity->eligibility, [$student->student_type, 'both'], true)
                ) {
                    abort(403, 'You are not eligible to apply for this internship.');
                }

                
                $validated = $request->validate([
                    'cover_letter' => ['required', 'string', 'min:50', 'max:5000'],
                ]);

                    $alreadyApplied = InternshipApplication::where('student_id', $student->id)
                ->where('internship_opportunity_id', $opportunity->id)
                ->exists();

                if ($alreadyApplied) {
                        return back()->with('error', 'You have already applied for this internship.');
                    }

                    $application = InternshipApplication::create([
                    'student_id' => $student->id,
                    'internship_opportunity_id' => $opportunity->id,
                    'cover_letter' => $validated['cover_letter'],
                    'status' => 'pending',
                    'submitted_at' => now(),
                ]);

                return redirect()
                ->route('student.internship-opportunities')
                ->with('success', 'Your internship application has been submitted successfully.');



            }

        

}
