<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::query()->where('is_active', true);

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('id')->get()->map(fn ($p) => $this->transform($p));

        return response()->json([
            'data'       => $products,
            'categories' => Product::where('is_active', true)
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return response()->json(['data' => $this->transform($product)]);
    }

    private function transform(Product $p): array
    {
        return [
            'id'          => $p->id,
            'slug'        => $p->slug,
            'name'        => $p->name,
            'description' => $p->description,
            'price'       => $p->price,
            'price_cents' => $p->price_cents,
            'currency'    => $p->currency,
            'image_url'   => $p->image_url,
            'category'    => $p->category,
            'stock'       => $p->stock,
        ];
    }
}
