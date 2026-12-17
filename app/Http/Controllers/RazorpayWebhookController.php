<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentWebhookEvent;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentService $payments): Response
    {
        $secret = (string) config('shop.razorpay_webhook_secret');
        if ($secret === '') {
            return response('Razorpay webhook secret is not configured.', 503);
        }

        $signature = (string) $request->header('X-Razorpay-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);
        if (! hash_equals($expected, $signature)) {
            return response('Invalid signature.', 400);
        }

        $eventId = (string) ($request->header('X-Razorpay-Event-Id') ?: hash('sha256', $request->getContent()));
        $payload = $request->json()->all();
        $event = PaymentWebhookEvent::firstOrCreate(
            ['event_id' => $eventId],
            [
                'gateway' => PaymentGateway::Razorpay->value,
                'event_type' => (string) ($payload['event'] ?? 'unknown'),
                'payload' => $payload,
            ]
        );

        if ($event->processed_at) {
            return response('Already processed.', 200);
        }

        $type = (string) ($payload['event'] ?? '');
        $entity = $payload['payload']['payment']['entity']
            ?? $payload['payload']['refund']['entity']
            ?? [];

        if ($type === 'payment.captured') {
            $this->markCaptured($entity, $payments);
        }

        if ($type === 'payment.failed') {
            $this->markFailed($entity);
        }

        if ($type === 'refund.processed') {
            $this->markRefunded($entity);
        }

        $event->update(['processed_at' => now(), 'event_type' => $type ?: $event->event_type]);

        return response('ok', 200);
    }

    protected function markCaptured(array $entity, PaymentService $payments): void
    {
        $order = $this->orderForEntity($entity);
        if (! $order || $order->payment_status === PaymentStatus::Paid) {
            return;
        }

        $payments->markPaid($order, PaymentGateway::Razorpay, $entity['id'] ?? null);
        $order->update(['status' => OrderStatus::Confirmed]);
    }

    protected function markFailed(array $entity): void
    {
        $payment = $this->paymentForEntity($entity);
        $payment?->update(['status' => PaymentStatus::Failed->value]);
        $payment?->order?->update(['payment_status' => PaymentStatus::Failed]);
    }

    protected function markRefunded(array $entity): void
    {
        $payment = Payment::query()->where('transaction_id', $entity['payment_id'] ?? '')->first()
            ?: $this->paymentForEntity(['order_id' => $entity['order_id'] ?? null, 'id' => $entity['payment_id'] ?? null]);

        if (! $payment) {
            return;
        }

        $meta = $payment->meta ?? [];
        $meta['refunds'] = array_merge($meta['refunds'] ?? [], [$entity]);
        $payment->update(['status' => PaymentStatus::Refunded->value, 'meta' => $meta]);
        $payment->order?->update([
            'payment_status' => PaymentStatus::Refunded,
            'status' => OrderStatus::Refunded,
        ]);
    }

    protected function orderForEntity(array $entity): ?Order
    {
        return $this->paymentForEntity($entity)?->order
            ?: Order::query()->where('order_number', $entity['notes']['store_order'] ?? '')->first();
    }

    protected function paymentForEntity(array $entity): ?Payment
    {
        $orderId = $entity['order_id'] ?? null;
        $paymentId = $entity['id'] ?? null;

        if (! $orderId && ! $paymentId) {
            return null;
        }

        return Payment::query()
            ->where('gateway', PaymentGateway::Razorpay->value)
            ->where(function ($query) use ($orderId, $paymentId) {
                if ($orderId) {
                    $query->orWhere('transaction_id', $orderId);
                }
                if ($paymentId) {
                    $query->orWhere('meta->payment_id', $paymentId);
                }
            })
            ->latest()
            ->first();
    }
}
