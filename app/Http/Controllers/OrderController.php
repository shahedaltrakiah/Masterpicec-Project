<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // -------------- Mange Orders Admin ------------------

    // Display all orders
    public function manageOrders(Request $request)
    {
        $search_status = $request->query('status', '');

        $orders = Order::when($search_status, function ($query, $status) {
            return $query->where('order_status', $status);
        })->with('user')->get();

        return view('admin.manage-orders', compact('orders', 'search_status'));
    }

    // Update status for the order
    public function updateOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->order_status = $request->input('status');
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    // -------------- Mange Messages User ------------------

    public function cancelOrder(Order $order)
    {
        // Check if the order is pending and within 1 hour of creation
        if ($order->order_status === 'pending' && $order->created_at->diffInHours(now()) < 1) {
            $order->order_status = 'canceled';
            $order->save();

            return redirect()->back()->with('success', 'Order has been canceled.');
        }

        return redirect()->back()->with('error', 'You can only cancel orders within 1 hour of placing them.');
    }

    // Handle the cart form submission
//    public function cart(Request $request)
//    {
//        // Assuming you're adding an item to the cart
//        $validated = $request->validate([
//            'item_id' => 'required|integer',
//            'quantity' => 'required|integer|min:1',
//        ]);
//
//        $cart = new Cart($validated);
//        $cart->user_id = auth()->id();
//        $cart->save();
//
//        return redirect()->route('user.cart')->with('success', 'Item added to cart!');
//    }

    public function cart()
    {

        return view ('user.cart');
    }

    // Handle the checkout form submission
    public function checkout(Request $request)
    {


        return view ('user.checkout');
    }
}
