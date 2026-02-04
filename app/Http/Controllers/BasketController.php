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
            'quantity' => 'required|integer',
        ]);

        // In production, filter by user
        $item = Basket::where('user_id', null)
                      ->where('product_id', $validated['product_id'])
                      ->first();

        // If the item is in the basket, modify its value
        if ($item)
            return $this->update($request);

        // Find the product
        $product = Product::find($validated['product_id']);
        
        // Handle cases where an invalid amount of stock is requested
        if ($product->stock < $validated['quantity']) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'not in stock',
            ], 400);
        }
        
        // Ammend the stock
        $product->stock -= $validated['quantity'];
        $product->save();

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
            'quantity' => $item->quantity,
            'stock_remaining' => $product->stock,
        ]);
    }

    public function update(Request $request)
    {
        // Server side validation
        $validated = $request->validate([
            'product_id'=> 'required|integer|min:0',
            'quantity' => 'required|integer',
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

        // Don't allow the user to remove more than is in their basket
        if ($item['quantity'] + $validated['quantity'] < 0) {
            return response()->json([
                'status'=> 'error',
                'message' => 'request to remove invalid number of items',
            ], 400);
        }
        
        // Find the product
        $product = Product::find($item['product_id']);
        
        // Handle cases where an invalid amount of stock is requested
        if ($product->stock < $validated['quantity']) {
            return response()->json([
                'status'=> 'error',
                'message'=> 'not in stock',
            ], 400);
        }
        
        // Ammend the stock
        $product->stock -= $validated['quantity'];
        $product->save();

        // Record most recent quantity changes in DB
        $item->quantity += $validated['quantity'];
        $item->save();
        
        // Remove the item if 0 are left in basket
        if ($item->quantity <= 0) {
            $item->delete();
            return response()->json([
                'status'=> 'success',
                'operation' => 'delete',
                'quantity' => 0,
                'cost' => 0,
                'stock_remaining' => $product->stock,
            ]);
        }

        return response()->json([
            'status'=> 'success',
            'operation' => 'update',
            'quantity' => $item->quantity,
            'cost' => $item->product->cost,
            'stock_remaining' => $product->stock,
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
        
        // Restore the stock
        $product = Product::find($item['product_id']);
        $product->stock += $item['quantity'];
        $product->save();

        // Remove the item from the basket
        $item->delete();

        return response()->json([
            'status'=> 'success',
            'stock_remaining' => $product->stock,
        ]);
    }

    public function clear(Request $request)
    {
        // In production, filter by user
        $items = Basket::where('user_id', null)->get();

        $stockUpdates = [];
        foreach ($items as $item) {
            // Restore the stock
            $product = Product::find($item['product_id']);
            $product->stock += $item['quantity'];
            $product->save();

            // Store the stock updates for the return result
            $stockUpdates[] = [
                'product_id'=> $product->id,
                'stock'=> $product->stock,
            ];

            // Remove the item from the basket
            $item->delete();
        }

        return response()->json([
            'status' => 'success',
            'items' => $stockUpdates,
        ]);
    }
}
