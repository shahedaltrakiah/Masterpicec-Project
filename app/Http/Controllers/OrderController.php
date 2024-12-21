<?php

namespace App\Http\Controllers;

use App\Models\Ingredients;
use App\Models\OrderItems;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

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

    public function showCheckout()
    {
        $subtotal = 0;

        // Retrieve the subtotal from cookies
        if (isset($_COOKIE['subtotal'])) {
            $subtotal = floatval($_COOKIE['subtotal']);
        }

        $shipping = 3.00;
        $total = $subtotal + $shipping;

        return view('user.checkout', compact('subtotal', 'shipping', 'total'));
    }


    public function submitOrder(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You need to be logged in to place an order.');
        }

        // Validate the address
        $request->validate([
            'address' => 'required|string|max:255',
        ]);

        // Create the order
        $order = new Order();
        $order->user_id = auth()->id();
        $order->delivery_address = $request->input('address');
        $order->order_status = 'pending';
        $order->total_amount = $request->input('total_price');
        $order->order_date = Now();

        $order->save();

        cookie()->queue(cookie()->forget('cart'));
        cookie()->queue(cookie()->forget('subtotal'));

        return redirect()->route('user.index')->with('success', 'Order Placed Successfully!');
    }

}
