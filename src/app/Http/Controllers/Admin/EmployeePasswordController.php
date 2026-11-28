<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Str;

class EmployeePasswordController extends Controller
{
    public function reset(int $id)
    {
        $employee = User::where('role', 'employee')
            ->findOrFail($id);

        // Buat password sementara secara otomatis
        $temporaryPassword = Str::password(12);

        // Simpan password baru
        // Model User menggunakan hashed cast
        $employee->password = $temporaryPassword;
        $employee->must_change_password = true;
        $employee->save();

        // Tampilkan password sementara satu kali kepada admin
        return redirect()
            ->route('admin.employees.show', $employee->id)
            ->with('success', 'Password karyawan berhasil direset.')
            ->with('temporary_password', $temporaryPassword);
    }
}
