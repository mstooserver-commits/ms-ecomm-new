<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class ShipBestService
{
    public function configured(): bool
    {
        return filled(config('shipbest.base_url'))
            && filled(config('shipbest.api_key'))
            && filled(config('shipbest.api_secret'));
    }

    public function missingConfiguration(): array
    {
        $missing = [];
        foreach ([
            'SHIPBEST_BASE_URL' => config('shipbest.base_url'),
            'SHIPBEST_API_KEY' => config('shipbest.api_key'),
            'SHIPBEST_API_SECRET' => config('shipbest.api_secret'),
        ] as $key => $value) {
            if (! filled($value)) {
                $missing[] = $key;
            }
        }

        return $missing;
    }

    public function serviceability(string $pincode, float $weightGrams = 500): array
    {
        if (! preg_match('/^[1-9][0-9]{5}$/', $pincode)) {
            return $this->result(false, 'Enter a valid 6-digit Indian PIN code.');
        }

        $remote = $this->call('serviceability', [
            'delivery_pincode' => $pincode,
            'pickup_location' => config('shipbest.pickup_location'),
            'weight' => $weightGrams,
        ]);

        if (($remote['configured'] ?? true) === false) {
            return $this->result(true, 'PIN code saved for checkout. Live courier serviceability needs the ShipBest merchant API. Estimated dispatch is 5–7 days within India.', [
                'source' => 'local',
                'pincode' => $pincode,
                'missing' => $remote['missing'] ?? [],
            ]);
        }

        return $remote;
    }

    public function rates(string $pincode, float $weightGrams = 500, ?float $orderValue = null): array
    {
        return $this->call('rates', [
            'delivery_pincode' => $pincode,
            'weight' => $weightGrams,
            'order_value' => $orderValue,
        ]);
    }

    public function eta(string $pincode): array
    {
        return $this->call('eta', ['delivery_pincode' => $pincode]);
    }

    public function couriers(string $pincode): array
    {
        return $this->call('couriers', ['delivery_pincode' => $pincode]);
    }

    public function createShipment(Order $order): array
    {
        $address = $order->shipping_address ?? [];

        return $this->call('create_shipment', [
            'order_number' => $order->order_number,
            'pickup_location' => config('shipbest.pickup_location'),
            'consignee' => $address,
            'weight' => 500,
            'payment_mode' => $order->payment_method === 'cod' ? 'COD' : 'Prepaid',
            'collectable_amount' => $order->payment_method === 'cod' ? $order->total : 0,
        ]);
    }

    public function label(Order $order): array
    {
        return $this->call('label', ['shipment_id' => $order->shipbest_shipment_id, 'awb' => $order->awb_number]);
    }

    public function schedulePickup(Order $order, ?string $date = null): array
    {
        return $this->call('pickup', [
            'shipment_id' => $order->shipbest_shipment_id,
            'pickup_date' => $date,
        ]);
    }

    public function track(Order $order): array
    {
        return $this->call('track', ['awb' => $order->awb_number ?: $order->tracking_number]);
    }

    public function cancel(Order $order): array
    {
        return $this->call('cancel', ['shipment_id' => $order->shipbest_shipment_id, 'awb' => $order->awb_number]);
    }

    public function createReturn(Order $order, string $reason): array
    {
        return $this->call('create_return', [
            'order_number' => $order->order_number,
            'awb' => $order->awb_number,
            'reason' => $reason,
        ]);
    }

    public function call(string $operation, array $payload): array
    {
        $url = config('shipbest.endpoints.'.$operation);
        $missing = $this->missingConfiguration();
        if (! filled($url)) {
            $missing[] = 'SHIPBEST_ENDPOINT_'.strtoupper($operation);
        }

        if ($missing !== []) {
            return $this->result(false, 'ShipBest '.$operation.' is not configured. Missing: '.implode(', ', $missing).'. No request was sent.', [
                'configured' => false,
                'missing' => $missing,
                'operation' => $operation,
            ]);
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.config('shipbest.api_key'),
            'X-Api-Secret' => (string) config('shipbest.api_secret'),
            'Accept' => 'application/json',
        ])->timeout(20)->post($url, $payload);

        return $this->fromResponse($response, $operation);
    }

    protected function fromResponse(Response $response, string $operation): array
    {
        $body = $response->json() ?? ['raw' => $response->body()];

        return $this->result($response->successful(), $response->successful()
            ? 'ShipBest '.$operation.' completed.'
            : 'ShipBest '.$operation.' failed.', [
            'configured' => true,
            'status' => $response->status(),
            'body' => $body,
        ]);
    }

    protected function result(bool $ok, string $message, array $extra = []): array
    {
        return array_merge([
            'ok' => $ok,
            'configured' => $extra['configured'] ?? $this->configured(),
            'message' => $message,
        ], $extra);
    }
}
