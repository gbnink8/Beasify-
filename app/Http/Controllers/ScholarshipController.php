<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function home()
    {
        $scholarships = Scholarship::latest()->take(3)->get();

        return view('home', compact('scholarships'));
    }

    public function index(Request $request)
    {
        $query = Scholarship::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('provider', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('education_level')) {
            $query->whereRaw(
                'FIND_IN_SET(?, education_level) > 0',
                [$request->education_level]
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $scholarships = $query->latest()->get();

        return view('scholarships.index', compact('scholarships'));
    }

    public function show($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view('scholarships.show', compact('scholarship'));
    }
}