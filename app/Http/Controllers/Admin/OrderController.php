<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private const VALID_TRANSITIONS = [
        'pending'    => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped'    => ['completed'],
        'completed'  => [],
        'cancelled'  => [],
        'paid'       => ['processing', 'cancelled'],
    ];

    // Daftar pesanan
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product', 'driver'])->latest();
        $drivers = \App\Models\User::where('role', 'driver')->get();

        $allowedStatuses = ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'];
        if ($request->filled('status') && in_array($request->status, $allowedStatuses)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders', 'drivers'));
    }

    // Status pesanan
    public function updateStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status'          => ['required', 'in:pending,paid,processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\-]+$/'],
            'driver_id'       => ['nullable', 'exists:users,id'],
        ], [
            'tracking_number.regex' => 'Nomor resi hanya boleh berisi huruf, angka, dan tanda hubung.',
        ]);

        $newStatus = $validated['status'];

        $currentStatus = $order->status;
        $allowed       = self::VALID_TRANSITIONS[$currentStatus] ?? [];

        if ($newStatus !== $currentStatus && !in_array($newStatus, $allowed)) {
            return redirect()->back()->with('error',
                "Status tidak valid: tidak bisa mengubah dari '{$currentStatus}' ke '{$newStatus}'."
            );
        }

        if ($newStatus === 'shipped' && empty($validated['driver_id']) && $order->delivery_method === 'delivery') {
            return redirect()->back()->with('error', 'Driver wajib dipilih saat status diubah ke "Dikirim".');
        }

        $updateData = ['status' => $newStatus];

        if (!empty($validated['tracking_number'])) {
            $updateData['tracking_number'] = strip_tags($validated['tracking_number']);
        }
        if (!empty($validated['driver_id'])) {
            $updateData['driver_id'] = $validated['driver_id'];
        }

        $order->update($updateData);

        $statusDescriptions = [
            'pending'    => 'Menunggu pembayaran dari pelanggan.',
            'paid'       => 'Pembayaran berhasil diverifikasi.',
            'processing' => 'Pesanan sedang diproses dan dikemas.',
            'shipped'    => 'Pesanan sedang dalam pengiriman oleh kurir.',
            'completed'  => 'Pesanan telah diterima oleh pelanggan.',
            'cancelled'  => 'Pesanan dibatalkan.',
        ];

        $order->trackings()->create([
            'status' => $newStatus,
            'description' => $statusDescriptions[$newStatus] ?? "Status pesanan diperbarui ke " . ucfirst($newStatus),
        ]);

        return redirect()->back()->with('success', "Pesanan #{$order->order_code} berhasil diperbarui ke status '{$newStatus}'.");
    }
}
