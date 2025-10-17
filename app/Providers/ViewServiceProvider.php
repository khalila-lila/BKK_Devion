<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Major;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
{
    // Ambil semua data yang ingin dibuat global
    $majors = Major::all();
    $jobs = Job::latest()->paginate(9);

    // Bagikan ke semua view
    View::share('majors', $majors);
    View::share('jobs', $jobs);
}
}
