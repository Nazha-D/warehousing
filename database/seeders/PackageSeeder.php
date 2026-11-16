<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Package::updateOrCreate( [
                'id' => 1]
    ,
            [
             
                'name' => 'unit'
            ]);
            Package::updateOrCreate([
                'id' => 2]
                ,
            [
                
                'name' => 'set'
            ]);
            Package::updateOrCreate(   [
                'id' => 3],
            [
               
                'name' => 'superset'
            ]);
            Package::updateOrCreate(
                 [
                'id' => 4],
            [
               
                'name' => 'palette'
            ]
            );
            Package::updateOrCreate(
                 [
                'id' => 5],
            [
               
                'name' => 'container'
            ]
            );
      
    }
}
