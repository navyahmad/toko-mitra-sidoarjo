<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    // Moderasi ulasan
    public function index()
    {
        $testimonials = Testimonial::with(['order', 'product'])->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    // Toggle persetujuan
    public function toggleApproval($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->is_approved = !$testimonial->is_approved;
        $testimonial->save();
        
        if ($testimonial->product) {
            $testimonial->product->updateRatings();
        }

        $status = $testimonial->is_approved ? 'ditampilkan' : 'disembunyikan';
        return redirect()->back()->with('success', "Ulasan berhasil $status!");
    }

    // Sinkronisasi rating
    public function sync()
    {
        $products = \App\Models\Product::all();
        foreach ($products as $product) {
            $product->updateRatings();
        }

        return redirect()->back()->with('success', "Seluruh rating produk telah berhasil disinkronkan dengan database ulasan!");
    }
}
