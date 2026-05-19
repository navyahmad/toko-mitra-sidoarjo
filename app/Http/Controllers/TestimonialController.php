<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    // Ulasan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'order_id'   => ['required', 'integer', 'exists:orders,id'],
            'rating'     => ['required', 'integer', 'min:1', 'max:5'],
            'review'     => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $order = \App\Models\Order::where('id', $validated['order_id'])
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Anda hanya dapat memberi ulasan untuk pesanan yang sudah selesai.');
        }

        $exists = Testimonial::where('order_id', $validated['order_id'])
            ->where('product_id', $validated['product_id'])
            ->exists();
        
        if ($exists) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini pada pesanan tersebut.');
        }

        $cleanReview = strip_tags($validated['review']);

        Testimonial::create([
            'product_id'    => $validated['product_id'],
            'order_id'      => $validated['order_id'],
            'customer_name' => auth()->user()->name,
            'rating'        => $validated['rating'],
            'review'        => $cleanReview,
            'is_approved'   => false,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Terima kasih! Ulasan Anda sedang menunggu persetujuan admin.');
    }
}
