<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Responses\ResponseFail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Responses\ResponseSuccess;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->orderBy('id', 'desc')->get();
        $users->each(function ($user) {
            $roles = $user->roles->map(fn($role) => $role->name);
            unset($user->roles);
            $user->roles = $roles;
        });
        return ResponseSuccess::successFound(['users' => $users]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:5|max:25',
            'email' => 'nullable|email|unique:users,email',
            'username' => 'nullable|string|min:5|unique:users,username',
            'password' => 'nullable|string|min:6',
            'komisariat' => 'nullable|string',
        ]);

        $notEmail = !isset($validated['email']);
        $notUsername = !isset($validated['username']);
        if ($notEmail && $notUsername) {
            return ResponseFail::failValidation('Email atau username diperlukan');
        }
        if ($notEmail) {
            $validated['email'] = uniqid('e_') . '@' . (isset($validated['komisariat']) ? $validated['komisariat'] : 'mail') . '.mail';
            $validated['email'] = strtolower($validated['email']);
            $validated['email'] = str_replace(' ', '-', $validated['email']);
        }
        if ($notUsername) {
            $validated['username'] = uniqid((isset($validated['komisariat']) ? $validated['komisariat'] . '_' : 'u_'));
            $validated['username'] = strtolower($validated['username']);
            $validated['username'] = str_replace(' ', '-', $validated['username']);
        }

        if (!isset($validated['password']) || empty($validated['password'])) {
            $validated['password'] = uniqid('p_');
        }

        $validated['must_change_password'] = true;

        $user = User::create($validated);

        return ResponseSuccess::successCreated(['user' => $user]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {

        // Ambil semua peran yang ada dari Spatie Permission
        $allRoles = Role::all();

        // Ubah koleksi peran menjadi format yang diinginkan
        $roles = $allRoles->map(function ($role) use ($user) {
            return [
                'label' => $role->name,
                'name' => $role->name,
                'value' => $user->hasRole($role->name)
            ];
        })->sortBy('label')->values(); // Opsional: urutkan berdasarkan label dan reset kunci array

        // Ganti 'roles' pada objek user
        // Penting: Pastikan tidak ada atribut 'roles' yang sudah ada atau sembunyikan jika ada
        unset($user['roles']); // Hapus atribut 'roles' yang mungkin sudah ada
        $user['roles'] = $roles;

        return ResponseSuccess::successFound(['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|filled|string|min:5|max:25',
            'email' => 'sometimes|filled|email|unique:users,email,' . $user->id,
            'username' => 'sometimes|filled|string|unique:users,username,' . $user->id,
            'password' => 'nullable|sometimes|string|min:6',
            'must_change_password' => 'sometimes|boolean',
            'komisariat' => 'nullable|string',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
            $validated['must_change_password'] = 1;
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return ResponseSuccess::successUpdated(['user' => $user]);
    }

    public function updateRole($id, Request $request)
    {
        $rules = [
            'name' => 'required',
            'value' => ['required', 'boolean'],
        ];

        $validator = Validator::make($request->all(), $rules, );
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return ResponseFail::failValidation($errors);
        }

        $role = $request->input('name');
        $value = $request->input('value');

        $user = User::find($id);
        if (!$user) {
            return ResponseFail::failNotFound("User tidak ditemukan");
        }

        $currentUser = $request->user();
        if ($currentUser['id'] == $id && $role == 'Admin') {
            return ResponseFail::failUnauthorized("Tidak boleh menetapkan diri sendiri!");
        }

        try {
            if ($value) {
                $user->assignRole($role);
            } else {
                $user->removeRole($role);
            }
        } catch (Exception $e) {
            return ResponseFail::exception($e);
        }

        return ResponseSuccess::successUpdated(['user' => $user], 'Update role (group) berhasil');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string|int $id)
    {
        if (Auth::user()->id == $id) {
            return ResponseFail::failUnauthorized('Tidak bisa menghapus diri sendiri');
        }
        $user = User::find($id);
        if (!$user) {
            return ResponseFail::failNotFound();
        }

        try {
            $user->delete();
            return ResponseSuccess::successDeleted();
        } catch (Exception $e) {
            if ($e->getCode() == 23000 || $e->getCode() == 1451) {
                return ResponseFail::failHasForeign();
            }
            return ResponseFail::failDelete();
        }
    }
}
