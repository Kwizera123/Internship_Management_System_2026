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
}
