<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{


    public function updatePassword(Request $request)
{
    $request->validate([
        'old_password' => 'required',
        'new_password' => 'required|string|min:8|confirmed',
    ]);

    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Cek password lama
    if (!Hash::check($request->old_password, $user->password)) {
        return back()->withErrors(['old_password' => 'Password lama tidak cocok.']);
    }

    // Update password baru
    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return redirect()->route('profile.show')->with('success', 'Password berhasil diubah.');

}

    /**
     * Tampilkan profil perusahaan
     */
    public function show()
    {

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Hanya perusahaan yang bisa akses profil ini
        if (!$user->isCompany()) {
            abort(403, 'Akses hanya untuk perusahaan.');
        }

        return view('profile.profile', compact('user'));
    }

    /**
     * Tampilkan form edit profil
     */
    public function edit()
    {

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->isCompany()) {
            abort(403, 'Akses hanya untuk perusahaan.');
        }

        return view('profile.edit', compact('user'));
    }

    /**
     * Simpan perubahan profil
     */
    public function update(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if (!$user->isCompany()) {
        abort(403, 'Akses hanya untuk perusahaan.');
    }

    if ($request->hasFile('company_logo') && !$request->filled(['company_name', 'business_field', 'address', 'telephone', 'email'])) {
        $request->validate([
            'company_logo' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($user->company_logo && Storage::exists('public/' . $user->company_logo)) {
            Storage::delete('public/' . $user->company_logo);
        }

        $path = $request->file('company_logo')->store('company_logos', 'public');
        $user->update(['company_logo' => $path]);

        return redirect()->route('profile.show')->with('success', 'Foto profil berhasil diperbarui.');
    }

    $request->validate([
        'company_name' => 'required|string|max:255',
        'business_field' => 'required|string|max:255',
        'address' => 'required|string|max:500',
        'telephone' => 'required|string|max:20',
        'email' => 'required|email',
        'company_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only(['company_name', 'business_field', 'address', 'telephone', 'email']);

    if ($request->hasFile('company_logo')) {
        if ($user->company_logo && Storage::exists('public/' . $user->company_logo)) {
            Storage::delete('public/' . $user->company_logo);
        }

        $path = $request->file('company_logo')->store('company_logos', 'public');
        $data['company_logo'] = $path;
    }

    $user->update($data);

    return redirect()->route('profile.show')->with('success', 'Profil perusahaan berhasil diperbarui.');
}


    public function destroy()
    {

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->company_logo && Storage::exists('public/' . $user->company_logo)) {
            Storage::delete('public/' . $user->company_logo);
        }

        $user->delete();

        Auth::logout();

        return redirect('/')->with('success', 'Profil perusahaan telah dihapus.');
    }

    public function studentProfile()
{
    $user = auth()->user();

    if ($user->role !== 'student') {
        abort(403, 'Akses ditolak');
    }

    return view('profile.student', compact('user'));
}

public function updateStudentPassword(Request $request)
{
    $request->validate([
        'old_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);

      /** @var \App\Models\User $user */
    $user = auth()->user();

    if (!Hash::check($request->old_password, $user->password)) {
        return back()->withErrors(['old_password' => 'Password lama salah.']);
    }

    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with('password_success', 'Password berhasil diperbarui!');
}

}
