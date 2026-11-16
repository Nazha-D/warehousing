<?php

namespace Database\Seeders;

use App\Models\ItemType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ItemType::updateOrCreate( [
                'id' => 1],
            [
                
                'name' => 'Regular',
               
            ]);
              ItemType::updateOrCreate(  [
                'id' => 2],
            [
                
                'name' => 'Services',
             
            ]);
              ItemType::updateOrCreate(  [
                'id' => 3],
            [
                
                'name' => 'With SubRef',
             
            ]);
       
    }
}
