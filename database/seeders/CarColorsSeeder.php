<?php

namespace Database\Seeders;

use App\Models\CarColor;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CarColorsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $colors = [
            'White',
            'Black',
            'Silver',
            'Gray',
            'Blue',
            'Red',
            'Green',
            'Beige',
            'Brown',
            'Yellow',
            'Orange',
            'Gold',
            'Maroon',
            'Purple',
            'Turquoise',
            'Pink',
        ];

        foreach ($colors as $color) {
            CarColor::firstOrCreate(['name' => $color,
                'user_id'=>null]);
          
        }
    }
}
