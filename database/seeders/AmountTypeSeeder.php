<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AmountType;

class AmountTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AmountType::truncate(); // clear old data to avoid duplicates

        AmountType::insert([
            ['id' => 1, 'name' => '%'],
            ['id' => 2, 'name' => 'Amount'],
        ]);
    }
}
