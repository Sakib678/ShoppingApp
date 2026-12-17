<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('create-product');
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::in(['Book', 'Music', 'Game'])],
            'page' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ]);
        $query = Product::query()->with('productType');
        if (!empty($data['search'])) {
            $term = '%'.$data['search'].'%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('name', 'like', $term));
        }
        if (!empty($data['category'])) {
            $query->whereHas('productType', fn ($q) => $q->where('type', $data['category']));
        }
        $stats = ['Total products' => Product::count()];
        foreach (['Book', 'Music', 'Game'] as $category) {
            $stats[$category] = Product::whereHas('productType', fn ($q) => $q->where('type', $category))->count();
        }
        return view('admin.index', [
            'stats' => $stats,
            'products' => $query->orderBy('id')->paginate(12)->appends($data),
        ]);
    }
}
