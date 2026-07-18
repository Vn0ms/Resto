<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\PaketMenu;
use App\Models\Store;
use App\Services\OcrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index($table)
    {
        $categories = Category::with(['menus' => function ($q) {
            $q->where('is_active', true);
        }])->whereHas('menus', function ($q) {
            $q->where('is_active', true);
        })->get();

        $store          = Store::first();
        $paketMenus     = PaketMenu::active()->get();
        $paymentSetting = \App\Models\PaymentSetting::first();

        return view('order', compact('categories', 'table', 'store', 'paketMenus', 'paymentSetting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number'   => 'required',
            'items'          => 'required|array',
            'items.*.id'     => 'required',
            'items.*.name'   => 'required|string',
            'items.*.price'  => 'required|numeric',
            'items.*.qty'    => 'required|integer|min:1',
            'payment_method' => 'required|in:qris,transfer,tunai',
        ]);

        $total = 0;
        foreach ($request->items as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $order = Order::create([
            'table_number'   => $request->table_number,
            'items'          => $request->items,
            'total_price'    => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Pesanan berhasil dibuat',
            'order_id' => $order->id,
        ]);
    }

    public function status($id)
    {
        $order = Order::find($id);
        
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'payment_status' => $order->payment_status,
            'status' => $order->status,
            'items' => $order->items,
            'total_price' => $order->total_price,
            'payment_method' => $order->payment_method,
            'created_at' => $order->created_at->format('d/m/Y H:i'),
            'table_number' => $order->table_number,
        ]);
    }

}

