<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InternshipApplication;

class InternshipApplicationController extends Controller
{
        public function index()
        {
         $applications = InternshipApplication::with([
            'student',
            'internshipOpportunity.organization',
        ])->latest()->get();

        return view('admin.internship-applications', compact('applications'));
        }

        public function show(InternshipApplication $application)
            {
                $application->load([
                    'student',
                    'internshipOpportunity.organization',
                ]);

                return view('admin.show-internship-application', compact('application'));
            } 

            public function updateStatus(Request $request, InternshipApplication $application)
                {
                    $validated = $request->validate([
                        'status' => ['required', 'in:under_review,accepted,rejected'],
                    ]);

                    $application->update([
                        'status' => $validated['status'],
                    ]);

                    return back()->with('success', 'Application status updated successfully.');
                }
    }
