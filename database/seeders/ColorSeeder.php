<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('colors')->insert([
            [
                'name' => 'Black',
                'hex_code' => '#000000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'White',
                'hex_code' => '#FFFFFF',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Red',
                'hex_code' => '#FF0000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Blue',
                'hex_code' => '#0000FF',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Brown',
                'hex_code' => '#8B4513',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gray',
                'hex_code' => '#808080',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Green',
                'hex_code' => '#00FF00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Yellow',
                'hex_code' => '#FFFF00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Purple',
                'hex_code' => '#800080',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Orange',
                'hex_code' => '#FFA500',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pink',
                'hex_code' => '#FFC0CB',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Navy',
                'hex_code' => '#000080',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Teal',
                'hex_code' => '#008080',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Indigo',
                'hex_code' => '#4B0082',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gold',
                'hex_code' => '#FFD700',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Silver',
                'hex_code' => '#C0C0C0',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bronze',
                'hex_code' => '#CD7F32',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Maroon',
                'hex_code' => '#800000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khaki',
                'hex_code' => '#F0E68C',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Coral',
                'hex_code' => '#FF7F50',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lavender',
                'hex_code' => '#E6E6FA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lime',
                'hex_code' => '#00FF00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cyan',
                'hex_code' => '#00FFFF',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Magenta',
                'hex_code' => '#FF00FF',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}