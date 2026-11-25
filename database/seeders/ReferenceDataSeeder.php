<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $this->call(PermissionsSeeder::class);
       $this->call(PackageSeeder::class);
       $this->call(ItemTypeSeeder::class);
       $this->call(SubrefSeeder::class);
       $this->call(CurrencySeeder::class);
       $this->call(ExchangeRateSeeder::class);
       $this->call(LineTypeSeeder::class);
    }
}
