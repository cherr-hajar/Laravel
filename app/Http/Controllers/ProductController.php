<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::when($search !== '', function ($query) use ($search) {
            $query->where('name', 'like', '%'.$search.'%');
        })->get();

        $totalProducts = Product::count();
        $totalQuantity = Product::sum('quantity');
        $stockValue = Product::sum(DB::raw('price * quantity'));

        return view('products.index', compact(
            'products',
            'search',
            'totalProducts',
            'totalQuantity',
            'stockValue'
        ));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        Product::create($this->validateProduct($request));

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit ajouté');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validateProduct($request));

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit modifié');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit supprimé');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);
    }
}
