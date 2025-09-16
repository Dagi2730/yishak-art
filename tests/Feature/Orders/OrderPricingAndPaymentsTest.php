<?php

namespace Tests\Feature\Orders;

use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderPricingAndPaymentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_price_request_and_admin_lists_it()
    {
        $user = User::factory()->create();

        $payload = [
            'items' => [
                [
                    'title' => 'Test Art',
                    'quantity' => 2,
                    'selectedSize' => 'M',
                    'minPrice' => null,
                    'basePrice' => null,
                ],
            ],
            'user_name' => 'Buyer',
            'user_email' => 'buyer@example.com',
        ];

        $response = $this->postJson('/api/orders', $payload);
        $response->assertCreated();
        $this->assertDatabaseHas('orders', ['status' => 'price-request']);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');
        $list = $this->getJson('/api/orders?status=price-request');
        $list->assertOk()->assertJsonStructure(['orders']);
    }

    public function test_convert_price_request_to_order_sets_total_and_pending()
    {
        $order = Order::factory()->create([
            'status' => 'price-request',
            'items' => [
                ['title' => 'A', 'quantity' => 1, 'selectedSize' => 'L', 'minPrice' => 1000],
                ['title' => 'B', 'quantity' => 2, 'selectedSize' => 'S', 'basePrice' => 500],
            ],
            'total_amount' => 0,
        ]);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');
        $res = $this->postJson("/api/price-requests/{$order->id}/convert");
        $res->assertOk();
        $order->refresh();
        $this->assertEquals('pending', $order->status);
        $this->assertEquals(1000 * 1 + 500 * 2, (int) $order->total_amount);
    }

    public function test_user_can_upload_payment_proof_and_admin_can_verify()
    {
        Storage::fake('public');

        $order = Order::factory()->create([
            'status' => 'pending',
            'total_amount' => 1500,
        ]);

        $file = UploadedFile::fake()->image('proof.jpg');

        $upload = $this->postJson('/api/payment-proofs', [
            'order_id' => $order->id,
            'transaction_id' => 'TX123',
            'screenshot' => $file,
        ]);
        $upload->assertCreated();

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');
        $index = $this->getJson('/api/payment-proofs');
        $index->assertOk();

        $proofId = $index->json('payment_proofs.0.id');
        $verify = $this->putJson("/api/payment-proofs/{$proofId}", ['status' => 'verified']);
        $verify->assertOk();

        $order->refresh();
        $this->assertEquals('accepted', $order->status);
    }
}


