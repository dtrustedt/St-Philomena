<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;

class PaystackGateway implements PaymentGatewayInterface
{
    public function initialize(array $payload): array
    {
        return Http::withToken(config('services.paystack.secret_key'))
            ->post('https://api.paystack.co/transaction/initialize', $payload)
            ->json();
    }

    public function verify(string $reference): array
    {
        return Http::withToken(config('services.paystack.secret_key'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}")
            ->json();
    }
}
