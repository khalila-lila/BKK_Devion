<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Major;
use App\Models\JobApplication;

class SiswaController extends Controller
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

        return view('siswa.index', compact('jobs', 'majors'));
    }

    public function show($id)
    {
        $job = Job::with(['user', 'major'])->findOrFail($id);
        return view('siswa.show', compact('job'));
    }

    public function dashboard(Request $request)
    {
        
        $query = Job::with(['user', 'major']);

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

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        $jobs = $query->latest()->paginate(9);
        $majors = Major::all();

        return view('dashboard.siswa', compact('jobs', 'majors'));
    }

    public function showApplyForm(Request $request)
    {
        $jobId = $request->query('job_id');

        if (!$jobId) {
            return redirect()->route('siswa.jobs.index')->with('error', 'Pilih job terlebih dahulu');
        }

        $job = Job::findOrFail($jobId);
        $user = auth()->user();

        $currentYear = date('Y');
        $isSiswa = $user->year_released > $currentYear;
        $isAlumni = $user->year_released <= $currentYear;

        if ($isSiswa && $job->job_type === 'Kerja') {
            return redirect()->back()->with('error', '❌ Maaf, lowongan kerja hanya bisa diakses oleh ALUMNI');
        }

        if ($isAlumni && $job->job_type === 'PKL') {
            return redirect()->back()->with('error', '❌ Maaf, promo PKL hanya bisa diakses oleh SISWA');
        }

        $majors = Major::all();
        return view('apply-form', compact('job', 'majors'));
    }

    public function applyJob(Request $request)
    {
        $request->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'sertifikat' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'jurusan' => 'required'
        ]);
        
        $jobId = $request->input('job_id');

        if (!$jobId) {
            return redirect()->back()->with('error', 'Job tidak valid');
        }

        $user = auth()->user();
        $job = Job::findOrFail($jobId);

        if ($user->role !== 'student') {
            return redirect()->back()->with('error', 'Hanya siswa/alumni yang dapat apply job.');
        }

        $currentYear = date('Y');
        $isSiswa = $user->year_released > $currentYear;
        $isAlumni = $user->year_released <= $currentYear;

        if ($isSiswa && $job->job_type === 'Kerja') {
            return redirect()->back()->with('error', '❌ Maaf, lowongan kerja hanya bisa diakses oleh ALUMNI');
        }

        if ($isAlumni && $job->job_type === 'PKL') {
            return redirect()->back()->with('error', '❌ Maaf, promo PKL hanya bisa diakses oleh SISWA');
        }

        $userEmail = $user->email ?? $user->nis . '@student.sch.id';

        JobApplication::create([
            'nama_lengkap' => $user->name,
            'nis' => $user->nis,
            'email' => $userEmail,
            'no_hp' => $user->telephone ?? '087812345678',
            'jurusan' => $request->jurusan,
            'cv' => 'cv-default.pdf',
            'sertifikat' => null,
            'job_id' => $job->id,
            'user_id' => $user->id,
        ]);

        $successMessage = $job->job_type === 'PKL'
            ? ' Lamaran PKL berhasil dikirim!'
            : ' Lamaran kerja berhasil dikirim!';

        return redirect()->route('siswa.jobs.index')->with('success', $successMessage);
    }
}
