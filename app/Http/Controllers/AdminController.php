<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;

class AdminController extends Controller
{
    public function dashboard()
    {
        $total = Scholarship::count();

        $open = Scholarship::where('status', 'open')->count();

        $closed = Scholarship::where('status', 'closed')->count();

        $upcoming = Scholarship::where('status', 'upcoming')->count();

        $scholarships = Scholarship::latest()->get();

        return view('admin.dashboard', compact(
            'total',
            'open',
            'closed',
            'upcoming',
            'scholarships'
        ));
    }
}