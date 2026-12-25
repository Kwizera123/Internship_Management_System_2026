<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Internship;
use App\Models\InternshipApplication;

class InternshipController extends Controller
{
    public function index()
        {
            $internships = Internship::with([
                'student',
                'organization',
                ])->latest()->get();

            return view('admin.internships', compact('internships'));
        }

        public function applications()
        {
            $applications = InternshipApplication::with([
                'student',
                'internshipOpportunity.organization',
            ])
            ->where('status', 'accepted')
            ->whereDoesntHave('internship')
            ->latest()
            ->get();

            return view('admin.internships.applications', compact('applications'));
        }
}
