<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $username = $request->username;

        // Deteksi tipe login: angka = student, email = company
        if (is_numeric($username)) {
            return $this->loginStudent($request);
        } else {
            return $this->loginCompany($request);
        }
    }

    private function loginCompany(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|email',
            'password' => 'required',
        ]);

        // Cari user dengan role company
        $user = User::where('email', $credentials['username'])
                    ->where('role', 'company')
                    ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            
            // Redirect ke route jobs untuk company
            return redirect()->intended(route('jobs.index'));
        }

        return back()->withErrors([
            'username' => 'Email atau password salah.',
        ])->withInput($request->only('username'));
    }

    private function loginStudent(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
            'year_entry' => 'nullable|integer|min:2000|max:2030',
            'year_released' => 'nullable|integer|min:2000|max:2030',
        ]);

        // Cari user dengan role student
        $user = User::where('nis', $credentials['username'])
                    ->where('role', 'student')
                    ->first();

        // Validasi tahun jika diisi
        if ($user) {
            if ($request->filled('year_entry') && $user->year_entry != $request->year_entry) {
                return back()->withErrors(['year_entry' => 'Tahun masuk tidak sesuai.'])->withInput();
            }
            if ($request->filled('year_released') && $user->year_released != $request->year_released) {
                return back()->withErrors(['year_released' => 'Tahun lulus tidak sesuai.'])->withInput();
            }
        }

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            
            // Redirect ke route siswa.jobs.index untuk siswa
            return redirect()->intended(route('siswa.jobs.index'));
        }

        return back()->withErrors([
            'username' => 'NIS atau password salah.',
        ])->withInput($request->only('username', 'year_entry', 'year_released'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }
}