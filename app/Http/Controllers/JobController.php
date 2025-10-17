<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Major;

class JobController extends Controller
{
    public function index(Request $request)
    {   
        $query = Job::with(['user', 'major']);

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->filled('major_id')) {
            $query->where('major_id', $request->major_id);
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        $jobs = $query->latest()->paginate(9);
        $majors = Major::all();

        return view('jobs.index', compact('jobs', 'majors'));
    }

    public function create()
    {
        $majors = Major::all();
        return view('jobs.create', compact('majors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'address'         => 'required|string|max:255',
            'job_type'        => 'required|in:PKL,Kerja',
            'major_id'        => 'required|exists:majors,id',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date',
        ]);

        $validated['user_id'] = auth()->id();
        Job::create($validated);

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil ditambahkan');
    }

    public function show($id)
    {
        $job = Job::with(['user', 'major'])->findOrFail($id);
        return view('jobs.show', compact('job'));
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);
        $majors = Major::all();

        if (auth()->id() !== $job->user_id) {
            abort(403);
        }

        return view('jobs.edit', compact('job', 'majors'));
    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        if (auth()->id() !== $job->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'required|string',
            'address'         => 'required|string|max:255',
            'job_type'        => 'required|in:PKL,Kerja',
            'major_id'        => 'required|exists:majors,id',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date',
        ]);

        $job->update($validated);
        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $job = Job::findOrFail($id);

        if (auth()->id() !== $job->user_id) {
            abort(403);
        }

        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil dihapus');
    }

    public function companyDashboard(Request $request)
    {
      
        $query = Job::with(['user', 'major'])
                    ->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('major_id')) {
            $query->where('major_id', $request->major_id);
        }

        $jobs = $query->latest()->paginate(9);
        $majors = Major::all();

        return view('dashboard.bkk', compact('jobs', 'majors'));
    }
}
