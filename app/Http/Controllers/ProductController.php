<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'filter' => ['nullable', 'string', Rule::in(['book', 'music', 'game', 'price_asc', 'price_desc'])],
            'page' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ]);
        $query = Product::query()->with('productType');
        if (!empty($data['search'])) {
            $term = $data['search'];
            $query->where(fn ($q) => $q->where('name', 'like', '%'.$term.'%')
                ->orWhere('title', 'like', '%'.$term.'%'));
        }
        switch ($data['filter'] ?? null) {
            case 'book': $query->where('product_type_id', 1); break;
            case 'music': $query->where('product_type_id', 2); break;
            case 'game': $query->where('product_type_id', 3); break;
            case 'price_asc': $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
        }
        return view('product', ['products' => $query->orderBy('id')->paginate(8)->appends($data)]);
    }

    public function create()
    {
        Gate::authorize('create-product');
        return view('productform');
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->safe()->except(['image']);
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('product_images', 'public');
            abort_unless($path, 500);
            $data['image'] = $path;
        }
        try {
            Product::create($data);
        } catch (Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }
        return redirect()->route('home');
    }

    public function show(int $id)
    {
        $product = Product::with('productType')->findOrFail($id);
        return view('product', ['products' => new LengthAwarePaginator([$product], 1, 1, 1, ['path' => url()->current()])]);
    }

    public function edit(int $id)
    {
        Gate::authorize('edit-product');
        return view('productform', ['product' => Product::findOrFail($id)]);
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->safe()->except(['image']);
        $old = $product->image;
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('product_images', 'public');
            abort_unless($path, 500);
            $data['image'] = $path;
        }
        try {
            $product->update($data);
        } catch (Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }
        if ($path && $old) $this->deleteImage($old);
        return redirect()->route('home');
    }

    public function destroy(int $id)
    {
        Gate::authorize('delete-product');
        $product = Product::findOrFail($id);
        $old = $product->image;
        $product->delete();
        if ($old) $this->deleteImage($old);
        return redirect()->route('home');
    }

    private function deleteImage(string $path): void
    {
        if (preg_match('~^product_images/[a-zA-Z0-9_-]+\.[a-zA-Z0-9]+$~D', $path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
