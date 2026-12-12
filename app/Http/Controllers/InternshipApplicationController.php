<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InternshipOpportunity;

class InternshipApplicationController extends Controller
{
    public function index()
        {

            $opportunities = InternshipOpportunity::where('approval_status', 'approved');

            $opportunities->with('organization');

            $opportunities->where('publication_status', 'published');

            $opportunities->whereDate('application_deadline', '>=', today());

            $opportunities = $opportunities->get();

            return view('student.internship-opportunities', compact('opportunities'));
            

        }

}
