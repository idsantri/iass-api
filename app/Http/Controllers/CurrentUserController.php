<?php

namespace App\Http\Controllers;

use App\Http\Responses\ResponseFail;
use App\Http\Responses\ResponseSuccess;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class CurrentUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $controller = new UserController();
        return $controller->show($user);
    }

    public function updatePassword(Request $request)
    {
        // Validasi input
        $validated = $request->validate(
            [
                'password_current' => 'required|string',
                'password' => 'required|string|min:6|confirmed',
            ],
            [
                'password_current.required' => 'Password lama harus diisi',
                'password_current.string' => 'Password lama harus berupa string',
                'password.required' => 'Password baru harus diisi',
                'password.string' => 'Password baru harus berupa string',
                'password.min' => 'Password baru minimal :min karakter',
                'password.confirmed' => 'Konfirmasi password baru tidak cocok',
            ]
        );

        $user = $request->user();

        // Validasi password lama
        if (!Hash::check($validated['password_current'], $user->password)) {
            return ResponseFail::failValidation('Password lama tidak sesuai.');
        }

        // Cek apakah password baru sama dengan password lama
        if (Hash::check($validated['password'], $user->password)) {
            return ResponseFail::failValidation('Password baru tidak boleh sama dengan password lama.');
        }

        // Update password dan status
        $user->update([
            'password' => $validated['password'],
            'must_change_password' => false,
        ]);

        // Hapus semua token user (logout dari semua sesi)
        $user->tokens()->delete();

        return ResponseSuccess::successUpdated(
            ['user' => $user],
            'Password berhasil diubah. Silakan login kembali.'
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate(
            [
                'name' => 'sometimes|filled|string|max:255',
                // 'email' => 'sometimes|filled|email|max:255|unique:users,email,' . $user->id,
                'username' => [
                    'sometimes',
                    'filled',
                    'string',
                    'unique:users,username,' . $user->id,
                    'regex:/^(?!.*[._-]{2})[a-zA-Z0-9](?!.*[._-]$)[a-zA-Z0-9._-]{3,20}$/',
                ],
                // 'warehouse_id' => 'nullable|exists:warehouses,id',
            ],
            [
                'username.regex' =>
                'Username hanya boleh mengandung huruf, angka, titik, underscore, dan dash. Tidak boleh mengandung spasi, diawali/diakhiri simbol, atau memiliki simbol berulang.',
            ]
        );

        if (isset($validated['username'])) {
            $validated['username'] = strtolower($validated['username']);
        }

        $user->update($validated);
        return ResponseSuccess::successUpdated(['user' => $user]);
    }
}
