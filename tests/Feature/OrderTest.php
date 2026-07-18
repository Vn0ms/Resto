<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic settings needed for the index page
        Store::create([
            'name' => 'Resto Test',
            'brand_name' => 'Resto Brand',
            'logo' => 'logo.png',
            'hours' => '08:00 - 22:00',
        ]);

        PaymentSetting::create([
            'qris_name' => 'Resto QRIS',
            'qris_image' => 'qris.png',
            'bank_name' => 'Bank BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Resto Owner',
        ]);
    }

    /**
     * Test Mengakses halaman meja via URL /{table} (Valid)
     */
    public function test_access_valid_table_returns_success(): void
    {
        // Create a category and active menu
        $category = Category::create(['name' => 'Minuman']);
        Menu::create([
            'category_id' => $category->id,
            'name' => 'Es Teh',
            'description' => 'Es Teh Manis',
            'price' => 5000,
            'is_active' => true,
        ]);

        $response = $this->get('/5');

        $response->assertStatus(200);
        $response->assertSee('Es Teh');
    }

    /**
     * Test Mengakses halaman meja dengan parameter tidak valid (Contoh: /abc)
     */
    public function test_access_invalid_table_returns_404(): void
    {
        $response = $this->get('/abc');

        $response->assertStatus(404);
    }

    /**
     * Test Mengirim data pesanan valid melalui request POST /orders
     */
    public function test_create_order_with_valid_data(): void
    {
        $payload = [
            'table_number' => '5',
            'items' => [
                [
                    'id' => 1,
                    'name' => 'Es Teh',
                    'price' => 5000,
                    'qty' => 2,
                ]
            ],
            'payment_method' => 'transfer',
        ];

        $response = $this->postJson('/orders', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat',
            ]);

        $this->assertDatabaseHas('orders', [
            'table_number' => '5',
            'total_price' => 10000,
            'payment_method' => 'transfer',
            'payment_status' => 'pending',
        ]);
    }

    /**
     * Test Mengirim data pesanan tanpa parameter wajib
     */
    public function test_create_order_missing_parameters_returns_422(): void
    {
        $payload = [
            'table_number' => '5',
            // 'items' is missing
            'payment_method' => 'transfer',
        ];

        $response = $this->postJson('/orders', $payload);

        $response->assertStatus(422);
    }
}
