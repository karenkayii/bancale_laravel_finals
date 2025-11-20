<?php

namespace App\Http\Controllers;

use App\Models\Brew;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['brew.category', 'user'])
            ->orderByDesc('created_at')
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request, Brew $brew)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = $data['quantity'];
        $total = $brew->price * $quantity;

        Order::create([
            'user_id' => $data['user_id'],
            'brew_id' => $brew->id,
            'quantity' => $quantity,
            'total' => $total,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Order placed successfully.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $order->update($data);

        return back()->with('success', 'Order status updated.');
    }
}
