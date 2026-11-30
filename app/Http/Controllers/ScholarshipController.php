<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;

class ScholarshipController extends Controller
{
    public function home()
    {
        $scholarships = Scholarship::latest()->take(3)->get();

        return view('home', compact('scholarships'));
    }

    public function index()
    {
        $scholarships = Scholarship::latest()->get();

        return view('scholarships.index', compact('scholarships'));
    }
}