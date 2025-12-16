<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
       
        // 1. Validasi payload (sinkronin frontend)
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'budget' => 'nullable|integer|min:0',
            'pool_pct' => 'nullable|integer|min:0|max:100',
        ]);
        
        $totalPrice = 0;

        // 2. Simpan order utama
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $totalPrice,
            'budget' => $request->budget ?? 0,
            'pool_pct' => $request->pool_pct ?? 0,
        ]);
        
        // 3. Hitung total_price di backend (Source of truth)
        

        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);

            $subtotal = $product->price * $item['qty'];
            $totalPrice += $subtotal;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
                'price' => $product->price,
            ]);
        }
        
        
        // 4. Update total_price di order
        $order->update([
            'total_price' => $totalPrice,
        ]);

        

        return response()->json([
            'message' => 'Order created',
            'order_id' => $order->id,
            'total_price' => $totalPrice,
        ], 201);
    }
    public function preview(Request $request)
    {
        $userId = $request->user()->id;
        
        $order = Order::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->with(['items.product'])
            ->first();

        // Kalau user belum pernah order
        if (!$order) {
            return response()->json(null);
        }
        $rawTotal = $order->items->sum(fn ($i) => $i->qty * $i->price);

        $poolPct = $order->pool_pct ?? 0;
        $poolDiscount = (int) round($rawTotal * $poolPct / 100);
        $totalBayar = $rawTotal - $poolDiscount;

        $MARKET_MARKUP = 1.15;
        $marketTotal = (int) round($rawTotal * $MARKET_MARKUP);

        $savings = $marketTotal - $totalBayar;

        return response()->json([
            'id' => $order->id,
            'created_at' => $order->created_at->toISOString(),

            'pricing' => [
                'raw_total' => $rawTotal,
                'pool_pct' => $poolPct,
                'pool_discount' => $poolDiscount,
                'total_bayar' => $totalBayar,
                'market_total' => $marketTotal,
                'savings' => $savings,
            ],

            'items' => $order->items->map(fn ($i) => [
                'name' => $i->product->name,
                'qty' => $i->qty,
                'price' => (int) $i->price,
                'subtotal' => (int) ($i->qty * $i->price),
            ])->values(),
        ]);

        logger($order->items->pluck('product.name'));

    }

}
