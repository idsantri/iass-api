<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Pengurus Wilayah']);
        Role::firstOrCreate(['name' => 'Pengurus Komisariat']);

        $user = User::create([
            'name' => 'Administrator',
            'email' => 'admin@mail.com',
            'username' => 'admin',
            'password' => '112233',
        ]);
        $user->assignRole('Admin');

        $user = User::create([
            'name' => 'Pengurus Wilayah',
            'email' => 'pw@mail.com',
            'username' => 'pw',
            'password' => '112233',
        ]);
        $user->assignRole('Pengurus Wilayah');

        $user = User::create([
            'name' => 'Pengurus Komisariat',
            'email' => 'pk@mail.com',
            'username' => 'pk',
            'password' => '112233',
        ]);
        $user->assignRole('Pengurus Komisariat');

        User::create([
            'name' => 'Guest',
            'email' => 'guest@mail.com',
            'username' => 'guest',
            'password' => '112233',
            'must_change_password' => true,
        ]);
        // $user->assignRole('Pengurus Komisariat');
    }
}
