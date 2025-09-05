<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display user's cart items
     */
    public function index()
    {
        $cartItems = Cart::with('product')
                        ->where('user_id', Auth::id())
                        ->latest()
                        ->get();

        $totalItems = $cartItems->sum('qty');
        $totalAmount = $cartItems->sum('sub_total');

        return view('cart.index', compact('cartItems', 'totalItems', 'totalAmount'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check stock availability
        if ($product->stock < $request->qty) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock
            ], 400);
        }

        $user = Auth::user();
        
        // Check if product already exists in cart
        $existingCart = Cart::where('user_id', $user->id)
                           ->where('product_id', $product->id)
                           ->first();

        if ($existingCart) {
            // Update existing cart item
            $newQty = $existingCart->qty + $request->qty;
            
            // Check stock for updated quantity
            if ($product->stock < $newQty) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak dapat menambah. Total akan melebihi stok. Stok tersedia: ' . $product->stock . ', Di keranjang: ' . $existingCart->qty
                ], 400);
            }
            
            $existingCart->update([
                'qty' => $newQty,
                'sub_total' => $newQty * $product->price
            ]);
            
            $cartItem = $existingCart;
        } else {
            // Create new cart item
            $subTotal = $request->qty * $product->price;
            
            $cartItem = Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'qty' => $request->qty,
                'price' => $product->price,
                'sub_total' => $subTotal
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_item' => $cartItem,
            'cart_count' => Cart::where('user_id', $user->id)->sum('qty')
        ]);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, Cart $cart)
    {
        // Check if cart belongs to authenticated user
        if ($cart->user_id !== Auth::id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'qty' => 'required|integer|min:1'
        ]);

        $product = $cart->product;
        
        // Check stock availability
        if ($product->stock < $request->qty) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock
            ], 400);
        }

        $cart->update([
            'qty' => $request->qty,
            'sub_total' => $request->qty * $cart->price
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Keranjang berhasil diperbarui',
            'cart_item' => $cart->fresh()
        ]);
    }

    /**
     * Remove item from cart
     */
    public function remove(Cart $cart)
    {
        // Check if cart belongs to authenticated user
        if ($cart->user_id !== Auth::id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $cart->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Item berhasil dihapus dari keranjang',
            'cart_count' => Cart::where('user_id', Auth::id())->sum('qty')
        ]);
    }

    /**
     * Clear all items from cart
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Keranjang berhasil dikosongkan',
            'cart_count' => 0
        ]);
    }

    /**
     * Get cart items count
     */
    public function count()
    {
        $count = Cart::where('user_id', Auth::id())->sum('qty');

        return response()->json([
            'status' => 'success',
            'count' => $count
        ]);
    }
}