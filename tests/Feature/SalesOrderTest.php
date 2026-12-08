<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Expedition;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/sales-orders');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_create_and_view_sales_order(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $customer = Customer::query()->firstOrFail();
        $product = Product::query()->where('code', 'J4.2.PCT.02')->firstOrFail();
        $kkEkspress = Expedition::query()->where('name', 'KK EKSPRESS')->firstOrFail();
        $samudra = Expedition::query()->where('name', 'SAMUDRA INDO PERSADA')->firstOrFail();

        $response = $this->actingAs($user)->post('/sales-orders', [
            'order_date' => '2026-12-08',
            'customer_id' => $customer->id,
            'items' => [
                ['product_id' => $product->id, 'qty' => 96],
            ],
            'expedition_ids' => [$kkEkspress->id, $samudra->id],
        ]);

        $order = SalesOrder::query()->firstOrFail();

        $response->assertRedirect(route('sales-orders.show', $order));
        $this->assertSame('SP-202612-0001', $order->order_number);
        $this->assertDatabaseCount('sales_order_items', 1);
        $this->assertDatabaseCount('sales_order_expeditions', 2);

        $this->actingAs($user)
            ->get(route('sales-orders.index'))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($user)
            ->get(route('sales-orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee($customer->name);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $response = $this->actingAs($user)->post('/sales-orders', []);

        $response->assertSessionHasErrors([
            'order_date',
            'customer_id',
            'items',
            'expedition_ids',
        ]);
    }

    public function test_store_rejects_duplicate_product_items(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::query()->where('email', 'admin@example.com')->firstOrFail();
        $customer = Customer::query()->firstOrFail();
        $product = Product::query()->firstOrFail();
        $expedition = Expedition::query()->firstOrFail();

        $response = $this->actingAs($user)->post('/sales-orders', [
            'order_date' => '2026-12-08',
            'customer_id' => $customer->id,
            'items' => [
                ['product_id' => $product->id, 'qty' => 10],
                ['product_id' => $product->id, 'qty' => 20],
            ],
            'expedition_ids' => [$expedition->id],
        ]);

        $response->assertSessionHasErrors(['items.0.product_id', 'items.1.product_id']);
        $this->assertDatabaseCount('sales_orders', 0);
    }
}
