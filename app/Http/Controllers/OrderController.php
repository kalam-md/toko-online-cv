<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                      ->with(['orderItems.product'])
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show checkout form
     */
    public function checkout()
    {
        $cartItems = Cart::where('user_id', Auth::id())
                        ->with('product')
                        ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong!');
        }

        $totalItems = $cartItems->sum('qty');
        $subtotal = $cartItems->sum('sub_total');
        $taxPercent = 11; // PPN 11%
        $taxAmount = ($subtotal * $taxPercent) / 100;
        $totalAmount = $subtotal + $taxAmount;

        return view('orders.checkout', compact(
            'cartItems', 
            'totalItems', 
            'subtotal', 
            'taxAmount', 
            'totalAmount',
            'taxPercent'
        ));
    }

    /**
     * Process checkout
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'notes' => 'nullable|string|max:1000'
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
                        ->with('product')
                        ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong!');
        }

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = $cartItems->sum('sub_total');
            $taxPercent = 11; // PPN 11%
            $taxAmount = ($subtotal * $taxPercent) / 100;
            $totalAmount = $subtotal + $taxAmount;

            // Generate order number
            $orderNo = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            // Create order
            $order = Order::create([
                'order_no' => $orderNo,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'tax_percent' => $taxPercent,
                'tax_amount' => $taxAmount,
                'total_price' => $totalAmount,
                'status' => 'pending',
                'send_to_number' => '6287708956070', // WhatsApp admin number
                'notes' => $request->notes,
                'user_id' => Auth::id()
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'price' => $cartItem->price,
                    'qty' => $cartItem->qty
                ]);

                // Update product stock
                $cartItem->product->decrement('stock', $cartItem->qty);
            }

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            // Generate WhatsApp message and URL
            $whatsappUrl = $order->getWhatsAppUrl();

            DB::commit();

            return view('orders.success', compact('order', 'whatsappUrl'));

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        // Check if order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $order->load(['orderItems.product']);

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        // Check if order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        try {
            DB::beginTransaction();

            // Restore product stock
            foreach ($order->orderItems as $item) {
                $item->product->increment('stock', $item->qty);
            }

            // Update order status
            $order->update(['status' => 'cancelled']);

            DB::commit();

            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibatalkan.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}