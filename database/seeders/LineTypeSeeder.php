<?php

namespace Database\Seeders;

use App\Models\LineType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class LineTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LineType::updateOrCreate([
                'id' => 1
              ],
            [
                  'name' => 'title',
              
            ]);
             LineType::updateOrCreate([
                'id' => 2],
            [
                
                'name' => 'item',
              
            ]);
             LineType::updateOrCreate(  [
                'id' => 3
                ],
            [
                'name' => 'combo',
              
            ]);
             LineType::updateOrCreate( [
                'id' => 4],
            [
                
                'name' => 'image',
              
            ]);
             LineType::updateOrCreate([
                'id' => 5
               ],
            [
                 'name' => 'note',
               
            ]);
       
    }
}
