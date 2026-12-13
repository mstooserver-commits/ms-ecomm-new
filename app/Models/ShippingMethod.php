<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'free_over', 'eta', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'free_over' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function priceFor(float $subtotal): float
    {
        if ($this->free_over !== null && $subtotal >= (float) $this->free_over) {
            return 0.0;
        }

        return (float) $this->price;
    }

    public static function defaultMethod(): ?self
    {
        if (! Schema::hasTable('shipping_methods')) {
            return null;
        }

        return static::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->first();
    }
}
