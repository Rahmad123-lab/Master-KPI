<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class FirstLoginPasswordController extends Controller
{
    /**
     * Menampilkan halaman wajib ganti password.
     */
    public function edit(Request $request)
    {
        $user = $request->user();

        if (! $user->isEmployee() || ! $user->must_change_password) {
            return redirect()->route(
                $user->isAdmin()
                    ? 'admin.dashboard'
                    : 'employee.dashboard'
            );
        }

        return view('auth.first-login-password');
    }

    /**
     * Memproses pergantian password pertama kali.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        if (! $user->isEmployee() || ! $user->must_change_password) {
            return redirect()->route(
                $user->isAdmin()
                    ? 'admin.dashboard'
                    : 'employee.dashboard'
            );
        }

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8),
            ],
        ], [
            'current_password.current_password' =>
                'Password awal yang dimasukkan tidak sesuai.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak cocok.',

            'password.different' =>
                'Password baru harus berbeda dari password awal.',
        ]);

        $user->password = $validated['password'];
        $user->must_change_password = false;
        $user->save();

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Password berhasil diperbarui. Selamat datang!');
    }
}
