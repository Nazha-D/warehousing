<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Currency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{  use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_seeder_runs_on_fresh_database_and_is_idempotent(): void
    {
       $this->seed();
       $this->seed();
       $company = Company::where('name', 'Default Company')->firstOrFail();
       $usd= Currency::where('code', 'USD')->firstOrFail();

       $this->assertDatabaseHas('companies', ['name' => 'Default Company']);
       $this->assertDatabaseHas('company_currencies',  
         [
        'company_id'  => $company->id,
        'currency_id' => $usd->id,
        'is_default'  => true,
         ]);
   $this->assertDatabaseCount('companies', 1);//make sure seeder is idempotent

    }
}
