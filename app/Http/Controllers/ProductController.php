<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('brand', 'like', "%$search%")
                  ->orWhere('model', 'like', "%$search%")
                  ->orWhere('category', 'like', "%$search%")
                  ->orWhere('subcategory', 'like', "%$search%");
            });
        }

        $products = $query->get();

        return response()->json($products);
    }

    //funzione per l'api che prende un singolo prodotto
    //la funzione show prende un singolo prodotto tramite l'id
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }
}
