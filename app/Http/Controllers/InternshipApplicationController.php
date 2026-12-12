<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InternshipOpportunity;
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


        public function create(InternshipOpportunity $opportunity)
        {
            return view('student.apply-internship', compact('opportunity'));
        }

        

}
