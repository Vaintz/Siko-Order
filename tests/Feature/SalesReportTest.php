<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_daily_sales_split_by_cash_and_qris(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Order::factory()->create(['payment_method' => Order::PAYMENT_CASH_KASIR, 'payment_status' => Order::PAYMENT_PAID, 'total_amount' => 20000]);
        Order::factory()->create(['payment_method' => Order::PAYMENT_QRIS_APP, 'payment_status' => Order::PAYMENT_PAID, 'total_amount' => 30000]);
        Order::factory()->create(['payment_method' => Order::PAYMENT_QRIS_KASIR, 'payment_status' => Order::PAYMENT_UNPAID, 'total_amount' => 50000]);

        $this->actingAs($cashier)->get(route('reports.sales'))
            ->assertOk()
            ->assertSee('Rp20.000')
            ->assertSee('Rp30.000')
            ->assertSee('Rp50.000');
    }

    public function test_sales_report_can_be_filtered_by_date_range(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Order::factory()->create(['queue_date' => today(), 'payment_status' => Order::PAYMENT_PAID, 'total_amount' => 25000]);
        Order::factory()->create(['queue_date' => today()->subDay(), 'payment_status' => Order::PAYMENT_PAID, 'total_amount' => 45000]);

        $this->actingAs($cashier)->get(route('reports.sales', ['from' => today()->toDateString(), 'to' => today()->toDateString()]))
            ->assertOk()
            ->assertSee('Rp25.000')
            ->assertDontSee('Rp45.000');
    }

    public function test_admin_can_export_paid_orders_as_excel_compatible_csv(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Order::factory()->create(['payment_status' => Order::PAYMENT_PAID, 'total_amount' => 32000]);

        $this->actingAs($cashier)->get(route('reports.sales.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertDownload();
    }

    public function test_csv_export_escapes_customer_names_that_could_be_spreadsheet_formulas(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Order::factory()->create([
            'customer_name' => '=HYPERLINK("https://example.com","click")',
            'payment_status' => Order::PAYMENT_PAID,
        ]);

        $response = $this->actingAs($admin)->get(route('reports.sales.export'));

        $response->assertOk();
        $this->assertStringContainsString(
            '\''.'=HYPERLINK',
            $response->streamedContent(),
        );
    }

    public function test_cashier_cannot_view_or_export_sales_reports(): void
    {
        $cashier = User::factory()->create(['role' => User::ROLE_KASIR]);

        $this->actingAs($cashier)->get(route('reports.sales'))->assertForbidden();
        $this->get(route('reports.sales.export'))->assertForbidden();
    }

    public function test_guest_cannot_view_sales_report(): void
    {
        $this->get(route('reports.sales'))->assertRedirect(route('login'));
    }
}
