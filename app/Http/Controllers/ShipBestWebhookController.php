<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentWebhookEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ShipBestWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $secret = (string) config('shipbest.webhook_secret');
        if ($secret === '') {
            return response('ShipBest webhook secret is not configured.', 503);
        }

        $signature = (string) $request->header('X-Shipbest-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        if (! hash_equals($expected, $signature)) {
            return response('Invalid signature.', 400);
        }

        $payload = $request->json()->all();
        $eventId = (string) ($payload['event_id'] ?? $request->header('X-Shipbest-Event-Id') ?: hash('sha256', $request->getContent()));
        $event = PaymentWebhookEvent::firstOrCreate(
            ['event_id' => 'shipbest:'.$eventId],
            [
                'gateway' => 'shipbest',
                'event_type' => (string) ($payload['status'] ?? $payload['event'] ?? 'shipment.update'),
                'payload' => $payload,
            ]
        );

        if ($event->processed_at) {
            return response('Already processed.', 200);
        }

        $awb = $payload['awb'] ?? $payload['awb_number'] ?? null;
        $orderNumber = $payload['order_number'] ?? $payload['reference'] ?? null;
        $order = Order::query()
            ->when($awb, fn ($query) => $query->where('awb_number', $awb)->orWhere('tracking_number', $awb))
            ->when($orderNumber, fn ($query) => $query->orWhere('order_number', $orderNumber))
            ->first();

        if ($order) {
            $order->update([
                'awb_number' => $awb ?: $order->awb_number,
                'tracking_number' => $awb ?: $order->tracking_number,
                'carrier' => $payload['courier'] ?? $order->carrier,
                'shipment_meta' => array_merge($order->shipment_meta ?? [], ['last_webhook' => $payload]),
            ]);
        }

        $event->update(['processed_at' => now()]);

        return response('ok', 200);
    }
}
