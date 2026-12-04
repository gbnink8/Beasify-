<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class AdminScholarshipController extends Controller
{
    public function create()
    {
        return view('admin.scholarships.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        Scholarship::create($data);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Beasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view('admin.scholarships.edit', compact('scholarship'));
    }

    public function update(Request $request, $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $data = $this->validateData($request);

        $scholarship->update($data);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Beasiswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $scholarship->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Beasiswa berhasil dihapus.');
    }

    private function validateData(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'provider' => 'required|string|max:255',
            'category' => 'required|in:Pemerintah,Swasta,Universitas,Lainnya',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'required|string',
            'education_level' => 'required|array|min:1',
            'education_level.*' => 'required|distinct|in:SD,SMP,SMA/SMK,D1,D2,D3,D4,S1,S2,S3,Umum',
            'deadline' => 'required|date',
            'status' => 'required|in:open,closed,upcoming',
            'registration_link' => 'required|url:http,https|max:255',
        ]);

        $data['education_level'] = implode(',', $data['education_level']);

        return $data;
    }
}