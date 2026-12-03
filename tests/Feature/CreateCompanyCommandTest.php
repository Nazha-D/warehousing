<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CreateCompanyCommandTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_company_with_valid_data_can_be_created_successfuly(): void
    {
       $this->artisan('company:create', ['name' => 'Acme', 'email' => 'admin@acme.test'])
    ->expectsQuestion('Admin password', 'secret-123')
    ->assertSuccessful();
    }

     public function test_company_with_invalid_email_cant_be_created(): void
    {
       $this->artisan('company:create', ['name' => 'Acme', 'email' => 'adminacme.test'])
    ->assertFailed();
    $this->assertDatabaseMissing('companies',['name' => 'Acme']);
    }
      public function test_company_with_invalid_password_cant_be_created(): void
    {
       $this->artisan('company:create', ['name' => 'Acme', 'email' => 'admin@acme.test'])
    ->expectsQuestion('Admin password', '123')
    ->assertFailed();
    $this->assertDatabaseMissing('companies',['name' => 'Acme']);
    }
}
