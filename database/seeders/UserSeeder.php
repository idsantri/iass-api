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
        Role::firstOrCreate(['name' => 'Pengurus Komisariat']);

        $user = User::create([
            'name' => 'Administrator',
            'email' => 'admin@mail.com',
            'username' => 'admin',
            'password' => '112233',
        ]);
        $user->assignRole('Admin');


        User::create([
            'name' => 'Guest',
            'email' => 'guest@mail.com',
            'username' => 'guest',
            'password' => '112233',
            'must_change_password' => true,
        ]);
    }
}
