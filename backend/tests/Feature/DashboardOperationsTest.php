<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_totals_use_quantity_pricing(): void
    {
        $this->postJson('/api/orders', [
            'name' => 'Sara',
            'phone' => '0612345678',
            'city_address' => 'Casablanca',
            'quantities' => ['Black' => 2],
        ])
            ->assertCreated()
            ->assertJsonPath('order.quantity', 2)
            ->assertJsonPath('order.total', 230);

        $this->postJson('/api/orders', [
            'name' => 'Sara',
            'phone' => '0612345678',
            'city_address' => 'Casablanca',
            'quantities' => ['Black' => 3],
        ])
            ->assertCreated()
            ->assertJsonPath('order.quantity', 3)
            ->assertJsonPath('order.total', 350);

        $this->postJson('/api/orders', [
            'name' => 'Sara',
            'phone' => '0612345678',
            'city_address' => 'Casablanca',
            'quantities' => ['Black' => 4],
        ])
            ->assertCreated()
            ->assertJsonPath('order.quantity', 4)
            ->assertJsonPath('order.total', 470);
    }

    public function test_dashboard_reports_cod_revenue_and_confirmed_pack_quantities(): void
    {
        $this->withSession(['admin_authenticated' => true]);
        $this->makeOrder('new', 100);
        $this->makeOrder('confirmed', 200, ['Black' => 2, 'Navy Blue' => 1]);
        $this->makeOrder('confirmed', 250, ['Black' => 2, 'Navy Blue' => 2, 'Pink' => 2]);
        $this->makeOrder('shipped', 300);
        $this->makeOrder('delivered', 400);
        $legacyDelivered = $this->makeOrder('new', 50);
        $this->makeOrder('cancelled', 500);
        DB::table('orders')->where('id', $legacyDelivered->id)->update(['status' => 'تم التوصيل']);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('data-stat="total">7', false)
            ->assertSee('data-stat="new">1', false)
            ->assertSee('data-stat="delivered">2', false)
            ->assertSee('data-stat="confirmed_value">750', false)
            ->assertSee('data-stat="realized_revenue">450', false)
            ->assertSee('data-status-count="shipping">1', false)
            ->assertSee('Black: 4')
            ->assertSee('Navy Blue: 3')
            ->assertSee('Pink: 2')
            ->assertSee('dir="ltr"', false)
            ->assertSee('action="/dashboard"', false)
            ->assertSee('data-status-url="/dashboard/orders/', false)
            ->assertSee('data-note-url="/dashboard/orders/', false)
            ->assertSee('data-delete-url="/dashboard/orders/', false)
            ->assertSee('id="add-order-button"', false)
            ->assertSee('data-edit-order', false)
            ->assertSee("const manualColors = ['Silver', 'Navy Blue', 'Pink', 'Mint Green', 'Gray', 'Black'];", false)
            ->assertSee("searchInput.addEventListener('input', updateVisibleOrders);", false)
            ->assertSee('Out for Delivery');
    }

    public function test_status_and_note_are_saved_through_dashboard_ajax_routes(): void
    {
        $this->withSession(['admin_authenticated' => true]);
        $order = $this->makeOrder('new', 100);

        $this->patchJson("/dashboard/orders/{$order->id}/status", ['status' => 'shipping'])
            ->assertOk()
            ->assertJsonPath('status', 'shipping')
            ->assertJsonPath('summary.statusCounts.shipping', 1);

        $this->patchJson("/dashboard/orders/{$order->id}/note", ['note' => 'Deliver at 6 PM'])
            ->assertOk()
            ->assertJsonPath('message', 'Note saved.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipping',
            'note' => 'Deliver at 6 PM',
        ]);
    }

    public function test_manual_order_can_be_created_with_custom_status_price_and_note(): void
    {
        $this->withSession(['admin_authenticated' => true]);

        $response = $this->postJson('/dashboard/orders', [
            'name' => 'Manual Customer',
            'phone' => '+212 612 345 678',
            'city_address' => 'Rabat, Agdal',
            'quantities' => ['Black' => 1, 'Pink' => 2, 'Mint Green' => 0, 'Navy Blue' => 0],
            'total' => 375,
            'status' => 'confirmed',
            'note' => 'Call before delivery',
        ]);

        $response->assertCreated()
            ->assertJsonPath('order.name', 'Manual Customer')
            ->assertJsonPath('order.quantity', 3)
            ->assertJsonPath('order.total', 375)
            ->assertJsonPath('order.status', 'confirmed')
            ->assertJsonPath('order.note', 'Call before delivery')
            ->assertJsonPath('summary.stats.total', 1)
            ->assertJsonPath('summary.statusCounts.confirmed', 1)
            ->assertJsonPath('summary.readyToPack.Black', 1)
            ->assertJsonPath('summary.readyToPack.Pink', 2);

        $this->assertDatabaseHas('orders', [
            'id' => $response->json('order.id'),
            'phone' => '+212 612 345 678',
            'city_address' => 'Rabat, Agdal',
        ]);
    }

    public function test_manual_order_can_be_edited_and_refreshes_dashboard_summary(): void
    {
        $this->withSession(['admin_authenticated' => true]);
        $order = $this->makeOrder('confirmed', 200, ['Black' => 2]);

        $this->patchJson("/dashboard/orders/{$order->id}", [
            'name' => 'Updated Customer',
            'phone' => '0712345678',
            'city_address' => 'Marrakech',
            'quantities' => ['Black' => 0, 'Pink' => 0, 'Mint Green' => 0, 'Navy Blue' => 1],
            'total' => 149,
            'status' => 'shipping',
            'note' => 'Updated delivery note',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Order updated.')
            ->assertJsonPath('order.name', 'Updated Customer')
            ->assertJsonPath('order.quantity', 1)
            ->assertJsonPath('order.total', 149)
            ->assertJsonPath('order.status', 'shipping')
            ->assertJsonPath('order.note', 'Updated delivery note')
            ->assertJsonPath('summary.statusCounts.confirmed', 0)
            ->assertJsonPath('summary.statusCounts.shipping', 1)
            ->assertJsonPath('summary.stats.confirmed_value', 149)
            ->assertJsonPath('summary.readyToPack', []);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'name' => 'Updated Customer',
            'phone' => '0712345678',
            'city_address' => 'Marrakech',
        ]);
    }

    public function test_manual_order_requires_at_least_one_item(): void
    {
        $this->withSession(['admin_authenticated' => true]);

        $this->postJson('/dashboard/orders', [
            'name' => 'Manual Customer',
            'phone' => '0612345678',
            'city_address' => 'Casablanca',
            'quantities' => ['Black' => 0],
            'total' => 119,
            'status' => 'confirmed',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Select at least one product.');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_moroccan_phone_numbers_are_normalized_for_whatsapp(): void
    {
        $this->assertSame('212612345678', $this->makeOrder('new', 100, phone: '06 12 34 56 78')->whatsapp_number);
        $this->assertSame('212712345678', $this->makeOrder('new', 100, phone: '07 12 34 56 78')->whatsapp_number);
        $this->assertSame('212612345678', $this->makeOrder('new', 100, phone: '+212 6 12 34 56 78')->whatsapp_number);
    }

    public function test_dashboard_search_matches_formatted_phone_numbers(): void
    {
        $this->withSession(['admin_authenticated' => true]);
        $matchingOrder = $this->makeOrder('shipped', 100, phone: '06 12 34 56 78', name: 'Matching Customer');
        $this->makeOrder('shipped', 200, phone: '06 11 11 11 11', name: 'Unrelated Customer');

        $this->get('/dashboard?status=shipping&search=612345678')
            ->assertOk()
            ->assertSee('Matching Customer')
            ->assertDontSee('Unrelated Customer');
    }

    public function test_delete_route_returns_updated_counts_and_removes_order(): void
    {
        $this->withSession(['admin_authenticated' => true]);
        $order = $this->makeOrder('new', 100);

        $this->deleteJson("/dashboard/orders/{$order->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Order deleted.')
            ->assertJsonPath('summary.stats.total', 0);

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_login_page_is_english_and_ltr(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('Sign in to your dashboard');
    }

    private function makeOrder(
        string $status,
        int $total,
        array $quantities = [],
        string $phone = '0612345678',
        string $name = 'Test Customer',
    ): Order {
        return Order::create([
            'name' => $name,
            'phone' => $phone,
            'city_address' => 'Casablanca',
            'quantities' => $quantities,
            'quantity' => array_sum($quantities),
            'total' => $total,
            'status' => $status,
        ]);
    }
}
