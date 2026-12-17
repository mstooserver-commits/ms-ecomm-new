<?php

namespace App\Livewire\Store;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ShopPage extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?string $category = null;

    #[Url]
    public ?string $brand = null;

    #[Url]
    public string $sort = 'featured';

    #[Url]
    public string $view = 'grid';

    #[Url]
    public ?int $min = null;

    #[Url]
    public ?int $max = null;

    #[Url]
    public bool $stock = false;

    #[Url]
    public bool $sale = false;

    #[Url]
    public ?string $collection = null;

    #[Url]
    public ?string $color = null;

    #[Url]
    public ?string $size = null;

    #[Url]
    public ?string $subcategory = null;

    #[Url]
    public ?string $fabric = null;

    #[Url]
    public ?string $occasion = null;

    public ?int $previewId = null;

    public function mount(?Collection $collection = null, ?string $categorySlug = null): void
    {
        if ($collection) {
            $this->collection = $collection->slug;
        }

        if ($categorySlug) {
            $this->category = $categorySlug;
        }
    }

    public function preview(int $productId): void
    {
        $this->previewId = $productId;
    }

    public function closePreview(): void
    {
        $this->previewId = null;
    }

    public function updated(string $property): void
    {
        if ($property !== 'previewId') {
            $this->resetPage();
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingMin(): void
    {
        $this->resetPage();
    }

    public function updatingMax(): void
    {
        $this->resetPage();
    }

    public function updatingStock(): void
    {
        $this->resetPage();
    }

    public function updatingSale(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'category', 'brand', 'sort', 'min', 'max', 'stock', 'sale', 'collection', 'color', 'size', 'subcategory', 'fabric', 'occasion']);
        $this->resetPage();
    }

    public function toggleWishlist(int $productId): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'), navigate: true);

            return;
        }

        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $productId);
        if ($existing->exists()) {
            $existing->delete();

            return;
        }

        Wishlist::create(['user_id' => Auth::id(), 'product_id' => $productId]);
    }

    public function render()
    {
        $query = Product::active()->with(['images', 'brand', 'category']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('sku', 'like', "%{$this->search}%")
                    ->orWhere('short_description', 'like', "%{$this->search}%");
            });
        }

        if ($this->category === 'new-arrivals') {
            $query->where(function ($q) {
                $q->where('is_new_arrival', true)
                    ->orWhereHas('category', fn ($category) => $category->where('slug', 'new-arrivals'));
            });
        } elseif ($this->category === 'sale') {
            $query->where(function ($q) {
                $q->where(fn ($sale) => $sale->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price'))
                    ->orWhereHas('category', fn ($category) => $category->where('slug', 'sale'));
            });
        } elseif ($this->category) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->category));
        }

        if ($this->brand) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $this->brand));
        }

        if ($this->min) {
            $query->where('price', '>=', $this->min);
        }

        if ($this->max) {
            $query->where('price', '<=', $this->max);
        }

        if ($this->stock) {
            $query->where('stock', '>', 0);
        }

        if ($this->sale) {
            $query->whereNotNull('compare_at_price')->whereColumn('compare_at_price', '>', 'price');
        }

        if ($this->collection) {
            $query->whereHas('collections', fn ($q) => $q->where('slug', $this->collection));
        }

        if ($this->color) {
            $query->whereHas('variants', fn ($q) => $q->where('color', $this->color)->where('is_active', true));
        }

        if ($this->size) {
            $query->whereHas('variants', fn ($q) => $q->where('size', $this->size)->where('is_active', true));
        }

        if ($this->subcategory) {
            $query->whereHas('subcategory', fn ($q) => $q->where('slug', $this->subcategory));
        }

        if ($this->fabric) {
            $query->where('fabric', $this->fabric);
        }

        if ($this->occasion) {
            $query->where('occasion', $this->occasion);
        }

        $query = match ($this->sort) {
            'popular' => $query->orderByDesc('views_count'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'featured' => $query->orderByDesc('is_best_seller')->orderByDesc('is_featured')->latest(),
            default => $query->latest(),
        };

        return view('livewire.store.shop-page', [
            'products' => $query->paginate(12),
            'categories' => Category::active()->orderBy('name')->get(),
            'brands' => Brand::where('is_active', true)->orderBy('name')->get(),
            'collections' => Collection::where('is_active', true)->orderBy('sort_order')->get(),
            'colors' => \App\Models\ProductVariant::query()->where('is_active', true)->whereNotNull('color')->distinct()->orderBy('color')->pluck('color'),
            'sizes' => \App\Models\ProductVariant::query()->where('is_active', true)->whereNotNull('size')->distinct()->orderBy('size')->pluck('size'),
            'fabrics' => Product::active()->whereNotNull('fabric')->distinct()->orderBy('fabric')->pluck('fabric'),
            'occasions' => Product::active()->whereNotNull('occasion')->distinct()->orderBy('occasion')->pluck('occasion'),
            'subcategories' => Subcategory::active()->when($this->category, fn ($q) => $q->whereHas('category', fn ($category) => $category->where('slug', $this->category)))->orderBy('name')->get(),
            'preview' => $this->previewId ? Product::active()->with(['images', 'variants', 'category'])->find($this->previewId) : null,
            'currentCategory' => $this->category
                ? Category::active()->where('slug', $this->category)->first()
                : null,
        ])->layout('layouts.store');
    }
}
