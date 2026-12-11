<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analytics,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = (string) $request->query('category', '');
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $inStock = $request->boolean('in_stock');
        $sort = (string) $request->query('sort', 'newest');

        $query = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($search !== '', function (Builder $builder) use ($search): void {
                $builder->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function (Builder $builder) use ($categorySlug): void {
                $builder->whereHas('category', fn (Builder $cat) => $cat->where('slug', $categorySlug));
            })
            ->when(is_numeric($minPrice), fn (Builder $builder) => $builder->where('price', '>=', (float) $minPrice))
            ->when(is_numeric($maxPrice), fn (Builder $builder) => $builder->where('price', '<=', (float) $maxPrice))
            ->when($inStock, fn (Builder $builder) => $builder->where('stock', '>', 0));

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        if ($search !== '' || $categorySlug !== '' || is_numeric($minPrice) || is_numeric($maxPrice) || $inStock) {
            $this->analytics->track(
                key: Analytic::KEY_CATALOG_SEARCH,
                metadata: [
                    'query' => $search,
                    'category' => $categorySlug,
                    'min_price' => $minPrice,
                    'max_price' => $maxPrice,
                    'in_stock' => $inStock,
                    'sort' => $sort,
                    'results_count' => $products->total(),
                ],
            );
        }

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'category' => $categorySlug,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'in_stock' => $inStock,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $this->analytics->track(
            key: Analytic::KEY_PRODUCT_VIEWED,
            productId: $product->id,
            metadata: [
                'category_id' => $product->category_id,
                'price' => (float) $product->price,
            ],
        );

        $relatedProducts = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->limit(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
