<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobManagementController extends Controller
{
    // Menampilkan semua lowongan
    public function index()
    {
        $jobs = Job::latest()->paginate(10);

        return view('admin.jobs.index', compact('jobs'));
    }

    // Menampilkan form tambah lowongan
    public function create()
    {
        $job = new Job();

        return view('admin.jobs.form', [
            'job' => $job,
            'isEdit' => false
        ]);
    }

    // Menyimpan lowongan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'employment_type' => 'required|string|max:100',
            'experience_level' => 'required|string|max:100',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'deadline' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        if (
            $validated['salary_min'] !== null &&
            $validated['salary_max'] !== null &&
            $validated['salary_max'] < $validated['salary_min']
        ) {
            return back()
                ->withErrors([
                    'salary_max' => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.'
                ])
                ->withInput();
        }

        Job::create($validated);

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Job $lowongan)
    {
        return view('admin.jobs.form', [
            'job' => $lowongan,
            'isEdit' => true
        ]);
    }

    // Memperbarui lowongan
    public function update(Request $request, Job $lowongan)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'employment_type' => 'required|string|max:100',
            'experience_level' => 'required|string|max:100',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'deadline' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        if (
            $validated['salary_min'] !== null &&
            $validated['salary_max'] !== null &&
            $validated['salary_max'] < $validated['salary_min']
        ) {
            return back()
                ->withErrors([
                    'salary_max' => 'Gaji maksimum tidak boleh lebih kecil dari gaji minimum.'
                ])
                ->withInput();
        }

        $lowongan->update($validated);

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui!');
    }

    // Menghapus lowongan
    public function destroy(Job $lowongan)
    {
        $lowongan->delete();

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }
}
