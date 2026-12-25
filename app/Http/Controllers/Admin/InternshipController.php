<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Internship;

class InternshipController extends Controller
{
    public function index()
        {
            $internships = Internship::with('student')->latest()->get();

            return view('admin.internships', compact('internships'));
        }
}
