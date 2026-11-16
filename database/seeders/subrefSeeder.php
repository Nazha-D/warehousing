<?php

namespace Database\Seeders;

use App\Models\Subref;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubrefSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Subref::updateOrCreate( [
                'id' => 1],
            [
              
                'name' => 'Serial Number'
            ]);
            
        Subref::updateOrCreate( [
                'id' => 2],
            [
               
                'name' => 'Expiry Date'
            ]);
            
        Subref::updateOrCreate( [
                'id' => 3],
            [
               
                'name' => 'Color'
            ]);
            
        Subref::updateOrCreate( [
                'id' => 4],
            [
                
                'name' => 'Size'
            ]);

      
    
    }
}
