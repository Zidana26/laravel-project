<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Perbaikan pada aturan validasi
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'prodi' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'role' => ['required', 'string', 'in:user,panitia'], // Aturan 'in' untuk pilihan
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // Aturan 'mimes' untuk tipe file
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $namaFile = null;
        // 2. Cek apakah user mengunggah foto
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            // 3. Buat nama file yang unik
            $namaFile = time() . '_' . $file->getClientOriginalName();
            // 4. Simpan file ke folder: storage/app/public/foto_profil
            $file->storeAs('public/foto_profil', $namaFile);
        }

        // 5. Simpan semua data ke database
        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'role' => $request->role,
            'foto' => $namaFile,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}