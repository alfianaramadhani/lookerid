<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Loker;

class LokerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Loker::create([
                'nama_loker' => 'LKR-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'status' => 'tertutup',
                'qr_token' => null,
                'token_expired_at' => null,
            ]);
        }
    }
}
