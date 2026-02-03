<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Basket;
use App\Models\Product;

class BasketController extends Controller
{
    public function index()
    {
        // List all products
        $products = Product::all();

        // In production, filter by user
        $items = Basket::where('user_id', null)->get();

        return view('pages.home', compact('products', 'items'));
    }

    public function add(Request $request)
    {
        // Server side validation
        $validated = $request->validate([
            'product_id'=> 'required|integer|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        // In production, filter by user
        $item = Basket::where('user_id', null)
                      ->where('product_id', $validated['product_id'])
                      ->first();

        // If the item is in the basket, modify its value
        if ($item) {
            $request->quantity = $item->quantity + $validated['quantity'];
            return $this->update($request);
        }

        // If the item isn't in the basket, add it
        $item = Basket::create([
            'user_id' => null,
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
        ]);

        return response()->json([
            'status' => 'success',
            'operation' => 'add',
            'element' => view("partials.basket-item", compact("item"))->render(),
        ]);
    }

    public function update(Request $request)
    {
        // Server side validation
        $validated = $request->validate([
            'product_id'=> 'required|integer|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        // In production, filter by user
        $item = Basket::where('user_id', null)
                      ->where('product_id', $validated['product_id'])
                      ->first();

        // If no item is found, handle error
        if (!$item) {
            return response()->json([
                'status'=> 'error',
                'message' => 'item not in basket',
            ], 400);
        }

        // Remove the item if 0 are left in basket
        if ($validated['quantity'] <= 0) {
            $item->delete();
            return response()->json([
                'status'=> 'success',
                'quantity' => 0,
                'cost' => 0,
            ]);
        }

        // Record most recent quantity changes in DB
        $item->quantity = $validated['quantity'];
        $item->save();

        return response()->json([
            'status'=> 'success',
            'operation' => 'update',
            'quantity' => $item->quantity,
            'cost' => $item->product->cost,
        ]);
    }

    public function delete(Request $request)
    {
        // Server side validation
        $validated = $request->validate([
            'product_id'=> 'required|integer|min:0',
        ]);

        // In production, filter by user
        $item = Basket::where('user_id', null)
                      ->where('product_id', $validated['product_id'])
                      ->first();

        // If no item is found, handle error
        if (!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'item not in basket',
            ], 400);
        }

        // Remove the item from the basket
        $item->delete();

        return response()->json([
            'status'=> 'success',
        ]);
    }

    public function clear(Request $request)
    {
        // In production, filter by user
        Basket::where('user_id', null)->delete();

        return response()->json([
            'status' => 'success',
        ]);
    }
}
