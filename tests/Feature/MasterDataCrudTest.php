<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Expedition;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_crud_customer(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($user)->get(route('customers.index'))->assertOk();

        $this->actingAs($user)->post(route('customers.store'), [
            'code' => 'CUST-999',
            'name' => 'PT Uji Coba',
            'address' => 'Jl. Test No. 1',
            'phone' => '031-123456',
        ])->assertRedirect(route('customers.index'));

        $customer = Customer::query()->where('code', 'CUST-999')->firstOrFail();

        $this->actingAs($user)->put(route('customers.update', $customer), [
            'code' => 'CUST-999',
            'name' => 'PT Uji Coba Updated',
            'address' => 'Jl. Test No. 2',
            'phone' => '031-654321',
        ])->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'name' => 'PT Uji Coba Updated']);

        $this->actingAs($user)->delete(route('customers.destroy', $customer))
            ->assertRedirect(route('customers.index'));

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_authenticated_user_can_crud_product(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($user)->get(route('products.index'))->assertOk();

        $this->actingAs($user)->post(route('products.store'), [
            'code' => 'TEST.PRD.01',
            'description' => 'PRODUK UJI COBA',
            'unit' => 'BTL',
            'cubic_unit' => 'KRT',
            'weight_kg_per_carton' => 5.5,
            'volume_m3_per_carton' => 0.015,
            'conversion' => 24,
            'unit_price' => 1000,
        ])->assertRedirect(route('products.index'));

        $product = Product::query()->where('code', 'TEST.PRD.01')->firstOrFail();

        $this->actingAs($user)->put(route('products.update', $product), [
            'code' => 'TEST.PRD.01',
            'description' => 'PRODUK UJI COBA REVISI',
            'unit' => 'DOS',
            'cubic_unit' => 'KRT',
            'weight_kg_per_carton' => 6.0,
            'volume_m3_per_carton' => 0.02,
            'conversion' => 12,
            'unit_price' => 1250,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'description' => 'PRODUK UJI COBA REVISI']);

        $this->actingAs($user)->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_authenticated_user_can_crud_expedition_and_validates_rates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($user)->get(route('expeditions.index'))->assertOk();

        $this->actingAs($user)->post(route('expeditions.store'), [
            'name' => 'EKSPEDISI TANPA TARIF',
            'rate_per_kg' => null,
            'rate_per_m3' => null,
        ])->assertSessionHasErrors('rate_per_kg');

        $this->actingAs($user)->post(route('expeditions.store'), [
            'name' => 'EKSPEDISI BARU',
            'rate_per_kg' => 3500,
            'rate_per_m3' => 800000,
        ])->assertRedirect(route('expeditions.index'));

        $expedition = Expedition::query()->where('name', 'EKSPEDISI BARU')->firstOrFail();

        $this->actingAs($user)->put(route('expeditions.update', $expedition), [
            'name' => 'EKSPEDISI BARU REVISI',
            'rate_per_kg' => 3600,
            'rate_per_m3' => null,
        ])->assertRedirect(route('expeditions.index'));

        $this->assertDatabaseHas('expeditions', ['id' => $expedition->id, 'name' => 'EKSPEDISI BARU REVISI']);

        $this->actingAs($user)->delete(route('expeditions.destroy', $expedition))
            ->assertRedirect(route('expeditions.index'));

        $this->assertDatabaseMissing('expeditions', ['id' => $expedition->id]);
    }
}
