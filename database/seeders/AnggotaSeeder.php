<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    private $komisariat = ['Timur', 'Barat', 'Utara', 'Selatan', 'Tengah'];
    private $kelompok = ['A', 'B', 'C', 'D', 'E'];
    // private $status = ['Aktif', 'Wafat', 'Non Aktif'];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake('id_ID');

        // Generate 150 anggota records
        for ($i = 0; $i < 150; $i++) {
            // Generate birthdate between 1960 and 2000
            $birthDate = $faker->dateTimeBetween('-65 years', '-23 years');

            DB::table('anggota')->insert([
                'id' => $faker->unique()->numerify(),
                'nama' => $faker->name,
                'nik' => $faker->nik, // Indonesian National ID
                'tmp_lahir' => $faker->city,
                'tgl_lahir' => $birthDate,

                // address fields
                'jl' => $faker->streetAddress,
                'rt' => $faker->numberBetween(1, 10),
                'rw' => $faker->numberBetween(1, 10),
                'desa' => $faker->streetName,
                'kecamatan' => $faker->cityName,
                'kabupaten' => $faker->city,
                'provinsi' => 'Jawa Timur',
                'kode_pos' => $faker->postcode,

                // contact information
                'no_hp' => $faker->e164PhoneNumber,
                'email' => $faker->unique()->safeEmail,

                // IASS fields
                'wilayah' => 'Bangkalan',
                'komisariat' => $faker->randomElement($this->komisariat),
                'kelompok' => $faker->randomElement($this->kelompok),
                // 'status' => $faker->randomElement($this->status),
            ]);
        }
    }
}
