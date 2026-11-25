<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_create_models_in_the_same_company(): void
    {
        $company = Company::factory()->create();

        $warehouse = Warehouse::factory()->recycle($company)->create();
        $item      = Item::factory()->recycle($company)->create();

        $this->assertSame($company->id, $warehouse->company_id);
        $this->assertSame($company->id, $item->company_id);
        $this->assertDatabaseCount('companies', 1);   // recycle ما عمل شركات زيادة
    }
}
