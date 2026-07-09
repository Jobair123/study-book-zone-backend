<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ebook;
use App\Models\Order;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'ebook_id' => 'required|exists:ebooks,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string|max:20',
        ]);

        $ebook = Ebook::findOrFail($data['ebook_id']);
        $amount = $ebook->discount_price ?? $ebook->price;

        $order = Order::create([
            'order_no' => 'SBZ-' . strtoupper(uniqid()),
            'ebook_id' => $ebook->id,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'amount' => $amount,
            'status' => 'pending',
        ]);

        // TODO: kick off payment gateway session here (SSLCommerz/bKash/Stripe)
        // return the redirect URL from the gateway to the frontend

        return response()->json([
            'order_no' => $order->order_no,
            'payment_url' => route('payment.checkout', $order->order_no), // placeholder
        ]);
    }
}
