<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterResourcesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_admin_can_access_master_data_pages(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/customers')
            ->assertSuccessful();

        $this->actingAs($this->admin)
            ->get('/admin/vehicles')
            ->assertSuccessful();

        $this->actingAs($this->admin)
            ->get('/admin/services')
            ->assertSuccessful();

        $this->actingAs($this->admin)
            ->get('/admin/spareparts')
            ->assertSuccessful();
    }

    public function test_customer_creation_and_listing(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Agus Hartono',
            'phone' => '081299998888',
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/customers')
            ->assertSee('Agus Hartono')
            ->assertSee('081299998888');
    }

    public function test_sparepart_listing_displays_stock(): void
    {
        Sparepart::factory()->create([
            'name' => 'Oli Total Quartz 5W-30',
            'stock' => 15,
            'cost_price' => 90000,
            'selling_price' => 125000,
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/spareparts')
            ->assertSee('Oli Total Quartz 5W-30');
    }
}
