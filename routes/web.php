<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\JobApplicationController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

// Halaman BKK publik (list lowongan + filter + search)
Route::get('/bkk', [JobController::class, 'index'])->name('bkk.index');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Dashboard & Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // CRUD Lowongan untuk Company
    Route::resource('jobs', JobController::class)->middleware('can:company');

    // Routes untuk Siswa
Route::prefix('siswa')->group(function () {
    Route::get('/jobs', [SiswaController::class, 'index'])->name('siswa.jobs.index');
    Route::get('/jobs/{id}', [SiswaController::class, 'show'])->name('siswa.jobs.show');

    // routes/web.php
Route::get('/apply', [SiswaController::class, 'showApplyForm'])->name('apply.form');
Route::post('/apply', [SiswaController::class, 'applyJob'])->name('apply.store');
});

    Route::get('/dashboard', function () {
    if (auth()->user()->role === 'company') {
        return redirect(route('jobs.index')); // ✅ Company ke jobs.index
    } else if (auth()->user()->role === 'student') {
        return redirect(route('siswa.jobs.index')); // ✅ Student ke siswa.jobs.index
    } else {
        // ✅ Fallback untuk role lainnya
        return redirect('/');
    }
})->name('dashboard');

    // Profile User
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/student', [ProfileController::class, 'studentProfile'])->name('profile.student');
    Route::put('/profile/student/password', [ProfileController::class, 'updateStudentPassword'])->name('profile.student.updatePassword');
});

if (app()->environment('local')) {
    Route::get('/test-performance', function() {
        $results = [];
        
        // Test 10 requests ke jobs page
        for ($i = 1; $i <= 10; $i++) {
            $start = microtime(true);
            
            // Simulate request ke jobs page
            app()->make('App\Http\Controllers\JobController')->index(request());
            
            $end = microtime(true);
            $time = round(($end - $start) * 1000, 2);
            $results[] = "Request #{$i}: {$time}ms";
        }
        
        return response()->json([
            'message' => 'Performance Test Completed',
            'results' => $results,
            'average' => round(array_sum(array_map(function($r) { 
                return (float) explode(':', $r)[1]; 
            }, $results)) / count($results), 2) . 'ms'
        ]);
    });
}

