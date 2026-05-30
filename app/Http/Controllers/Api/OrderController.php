<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar Order'
        ]);
    }

public function store(Request $request)
{
    DB::beginTransaction();

    try {

        $order = Order::create([
            'user_id' => 1,
            'total_price' => 50000,
            'status' => 'pending',
            'notes' => 'Pesanan pertama'
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => 1,
            'quantity' => 2,
            'unit_price' => 25000
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Order berhasil dibuat',
            'data' => $order
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Gagal membuat order',
            'error' => $e->getMessage()
        ], 500);
    }
}
}