<?php

namespace App\Livewire\Store;

use App\Models\Order;
use Livewire\Component;

class TrackOrder extends Component
{
    public string $orderNumber = '';

    public string $email = '';

    public ?string $message = null;

    public ?int $orderId = null;

    public function lookup(): void
    {
        $this->validate([
            'orderNumber' => 'required|string|max:40',
            'email' => 'required|email',
        ]);

        $order = Order::query()
            ->with(['items', 'user'])
            ->where('order_number', strtoupper(trim($this->orderNumber)))
            ->first();

        $email = strtolower(trim($this->email));
        $matches = $order && (
            strtolower((string) $order->guest_email) === $email
            || strtolower((string) $order->user?->email) === $email
        );

        if (! $matches) {
            $this->orderId = null;
            $this->message = 'No order matches that number and email.';

            return;
        }

        $this->orderId = $order->id;
        $this->message = null;
    }

    public function render()
    {
        return view('livewire.store.track-order', [
            'order' => $this->orderId ? Order::with('items')->find($this->orderId) : null,
        ])->layout('layouts.store');
    }
}
