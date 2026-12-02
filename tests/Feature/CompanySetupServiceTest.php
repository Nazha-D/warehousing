<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\User;
use App\Services\CompanySetupService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CompanySetupServiceTest extends TestCase
{
    use RefreshDatabase;
   
    public function test_create_company(): void
    {
      
        $companySetupService=app(CompanySetupService::class);
        $company=$companySetupService->create('Test_Company','testadmin@test.test','password');
    
        $this->assertDatabaseHas('companies',['name'=>'Test_Company']);
        $this->assertDatabaseHas('users',['email'=>'testadmin@test.test','company_id'=>$company->id]);
        $this->assertDatabaseHas('roles',[  'name' => 'super-admin',
            'company_id' => $company->id,
            'guard_name' => 'web',],);
            $usd=Currency::where('code', 'USD')->firstOrFail();
            $this->assertDatabaseHas('company_currencies',['company_id'=>$company->id,'currency_id'=>$usd->id,'is_default'=>true]);

        $this->assertDatabaseHas('taxation_groups',['company_id' => $company->id,
            'name' => 'Standard',
            'code' => 'STANDARD',
            'active' => true,]);
           $this->assertDatabaseHas('categories',[ 'category_name'=>'STANDARD',
                'company_id'=>$company->id]);  
                $user = User::where('email', 'testadmin@test.test')->firstOrFail();
                  $this->assertTrue($user->hasRole('super-admin'), 'The admin user should have the super-admin role.');
            $this->assertTrue(Hash::check('password', $user->password),'The admin password should be hashed from the given value.');
            
            }

    public function test_nothing_is_saved_when_a_step_fails():void
    {
         Currency::where('code', 'USD')->delete();
        $this->assertThrows(
    fn () => app(CompanySetupService::class)->create('Broken Co', 'admin@broken.test', 'password'),
    ModelNotFoundException::class
);
$this->assertDatabaseMissing('companies',['name'=>'Broken Co']);
$this->assertDatabaseMissing('users',['email'=>'admin@broken.test']);
    }
}

