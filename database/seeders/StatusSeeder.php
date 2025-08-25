<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = ['Wafat', 'Aktif', 'Pindah'];

        // Ambil 50% member secara acak
        $members = Member::inRandomOrder()->take(Member::count() / 2)->get();

        foreach ($members as $member) {
            Status::create([
                'member_id' => $member->id,
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
