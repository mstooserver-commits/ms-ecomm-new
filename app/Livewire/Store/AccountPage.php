<?php

namespace App\Livewire\Store;

use App\Enums\OrderStatus;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ReturnRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AccountPage extends Component
{
    public array $address = [
        'label' => 'Home',
        'first_name' => '',
        'last_name' => '',
        'phone' => '',
        'address_line_1' => '',
        'city' => '',
        'state' => '',
        'postal_code' => '',
        'country' => 'IN',
    ];

    public ?int $returnOrderId = null;

    public string $returnReason = 'Size';

    public string $returnDescription = '';

    public function saveAddress(): void
    {
        $data = $this->validate([
            'address.label' => 'required|string|max:40',
            'address.first_name' => 'required|string|max:80',
            'address.last_name' => 'required|string|max:80',
            'address.phone' => 'nullable|string|max:20',
            'address.address_line_1' => 'required|string|max:255',
            'address.city' => 'required|string|max:80',
            'address.state' => 'required|string|max:80',
            'address.postal_code' => 'required|digits:6',
        ])['address'];

        $data['user_id'] = Auth::id();
        $data['country'] = 'IN';
        $data['is_default'] = Auth::user()->addresses()->doesntExist();
        Address::create($data);
        $this->reset('address');
        $this->address['label'] = 'Home';
        $this->address['country'] = 'IN';
        session()->flash('success', 'Address saved.');
    }

    public function deleteAddress(int $id): void
    {
        Address::where('user_id', Auth::id())->whereKey($id)->delete();
    }

    public function cancelOrder(int $orderId): void
    {
        DB::transaction(function () use ($orderId) {
            $order = Order::query()->where('user_id', Auth::id())->lockForUpdate()->findOrFail($orderId);
            if (! in_array($order->status, [OrderStatus::Pending, OrderStatus::Confirmed], true)) {
                throw new \RuntimeException('This order can no longer be cancelled.');
            }

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
                if ($item->product_variant_id) {
                    ProductVariant::whereKey($item->product_variant_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => OrderStatus::Cancelled]);
        });

        session()->flash('success', 'Order cancelled.');
    }

    public function requestReturn(): void
    {
        $this->validate([
            'returnOrderId' => 'required|integer',
            'returnReason' => 'required|string|max:120',
            'returnDescription' => 'nullable|string|max:1000',
        ]);

        $order = Order::query()->where('user_id', Auth::id())->findOrFail($this->returnOrderId);
        abort_unless(in_array($order->status, [OrderStatus::Delivered, OrderStatus::Shipped], true), 422);

        ReturnRequest::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'reason' => $this->returnReason,
            'description' => $this->returnDescription,
            'status' => 'pending',
        ]);

        $this->reset(['returnOrderId', 'returnDescription']);
        session()->flash('success', 'Return request submitted.');
    }

    public function render()
    {
        $user = Auth::user();

        return view('livewire.store.account-page', [
            'orders' => $user->orders()->latest()->limit(12)->get(),
            'addresses' => $user->addresses()->latest()->get(),
            'returns' => ReturnRequest::where('user_id', $user->id)->latest()->get(),
        ])->layout('layouts.store');
    }
}
