<?php
namespace App\Services;

use App\Models\Category;
use App\Models\Company;
use App\Models\Currency;
use App\Models\TaxationGroup;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CompanySetupService{
    public function create(string $name, string $adminEmail, string $adminPassword):Company
    {
        return DB::transaction(function()use($name,$adminEmail,$adminPassword){
        $company=Company::create(['name'=>$name]); 
        app(PermissionRegistrar::class)
            ->setPermissionsTeamId($company->id);

  
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super-admin',
            'company_id' => $company->id,
            'guard_name' => 'web',
        ]);


        $user = User::create([
            'name' =>  'Super Admin',
            'email' => $adminEmail,
            'password' => Hash::make($adminPassword),
            'company_id' => $company->id,
        ]);
       
        $user->assignRole($superAdminRole);
        $usd = Currency::where('code', 'USD')->firstOrFail();

        $company->currencies()->attach($usd->id, [
            'is_default' => true
        ]);
        $taxationGroup = TaxationGroup::create([
            'company_id' => $company->id,
            'name' => 'Standard',
            'code' => 'STANDARD',
            'active' => true,

        ]);

        TaxRate::create([
            'taxation_group_id' => $taxationGroup->id,
            'tax_rate' => 11.00,
            'start_date' => now(),
        ]);
        Category::create(
            [
                'category_name'=>'STANDARD',
                'company_id'=>$company->id
            ]
        );

return $company;
});
    }
}