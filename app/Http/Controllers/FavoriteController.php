<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $scholarships = $request->user()->favorites()->get();

        return view('favorites.index', compact('scholarships'));
    }

    public function store(Request $request, $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $request->user()->favorites()
            ->syncWithoutDetaching([$scholarship->id]);

        return back()->with('success', 'Beasiswa berhasil disimpan.');
    }

    public function destroy(Request $request, $id)
    {
        $request->user()->favorites()->detach($id);

        return back()->with('success', 'Beasiswa dihapus dari favorit.');
    }
}