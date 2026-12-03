<?php

namespace App\Console\Commands;

use App\Services\CompanySetupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company:create {name} {email}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a company with its admin user and default setup';

    /**
     * Execute the console command.
     */
    public function handle(CompanySetupService $companySetup):int
    {
      $name=$this->argument('name');
      $email=$this->argument('email');
     
        $validator = Validator::make(compact('name', 'email'), [
        'name'  => ['required', 'string', 'min:3','unique:companies,name'],
        'email' => ['required', 'email', 'unique:users,email'],
        ]);
      if($this->printErrors($validator)) return self::FAILURE;
     $password = $this->secret('Admin password');   
     $validator = Validator::make(compact('password'), [
             'password'=>['required',Password::min(8)]   
     ],
        );
 if($this->printErrors($validator)) return self::FAILURE; 
      $company=$companySetup->create($name,$email,$password);
      $this->info("Company {$company->name} created.");
      return self::SUCCESS;
    }
    private function printErrors(\Illuminate\Validation\Validator $validator): bool
{
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }
        return true;
    } 
    return false;
}
}
