<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MidtransService
{
    protected $serverKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $this->baseUrl = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com/v1'
            : 'https://api.sandbox.midtrans.com/v1';
    }

    /**
     * Membuat Payment Link & mengembalikan response JSON dari Midtrans.
     */
    public function createPaymentLink(string $orderId, int $amount, array $customer): array
    {
        $response = Http::withBasicAuth($this->serverKey, '')
            ->post($this->baseUrl . '/payment-links', [
                "transaction_details" => [
                    "order_id"     => $orderId,
                    "gross_amount" => $amount,
                ],
                "item_details" => [[
                    "id"       => "loker-" . $orderId,
                    "name"     => "Sewa Loker",
                    "price"    => $amount,
                    "quantity" => 1,
                ]],
                "customer_details" => [
                    "first_name" => $customer['name']  ?? 'User',
                    "email"      => $customer['email'] ?? 'user@example.com',
                ],
                "title"       => "Pembayaran Loker",
                "usage_limit" => 1,

                // ✅ Tambahin expiry biar Midtrans ngerti format waktunya (UTC)
                "expiry" => [
                    "start_time" => now()->setTimezone('UTC')->format('Y-m-d H:i:s') . ' +0000',
                    "unit"       => "hours",
                    "duration"   => 24 // expired dalam 24 jam
                ]
            ]);

        $json = $response->json();

        // Logging supaya bisa debug kalau gagal
        \Log::info('Midtrans Payment Link Response', $json);

        return $json;
    }

}
