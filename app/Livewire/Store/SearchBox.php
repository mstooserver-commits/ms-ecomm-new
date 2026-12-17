<?php

namespace App\Livewire\Store;

use App\Models\Product;
use Livewire\Component;

class SearchBox extends Component
{
    public string $query = '';

    public function render()
    {
        $results = mb_strlen(trim($this->query)) < 2
            ? collect()
            : Product::active()
                ->with('images')
                ->where(function ($builder) {
                    $term = '%'.trim($this->query).'%';
                    $builder->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term)
                        ->orWhere('fabric', 'like', $term);
                })
                ->limit(6)
                ->get();

        return view('livewire.store.search-box', ['results' => $results]);
    }
}
