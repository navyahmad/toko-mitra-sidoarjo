<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    // Proses pembayaran
    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return redirect()->route('orders.detail', $order->id)
                ->with('info', 'Pesanan ini sudah diproses atau dibatalkan.');
        }

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
        
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [],
        ];

        if (!Config::$serverKey) {
            return redirect()->route('orders.detail', $order->id)
                ->with('error', 'Konfigurasi Midtrans gagal: Server Key tidak ditemukan. Pastikan sudah diatur di file .env');
        }

        if (!$order->midtrans_token) {
            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_code . '-' . time(),
                    'gross_amount' => (int) $order->total_amount,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'email'      => $order->customer_email ?? 'customer@example.com',
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
                $order->update([
                    'midtrans_token'    => $snapToken,
                    'midtrans_order_id' => $params['transaction_details']['order_id'],
                ]);
            } catch (\Exception $e) {
                \Log::error('Midtrans Error: ' . $e->getMessage(), ['params' => $params]);
                
                return redirect()->route('orders.detail', $order->id)
                    ->with('error', 'Gagal terhubung ke pembayaran: ' . $e->getMessage());
            }
        }

        return view('payment.show', compact('order'));
    }

    // Callback webhook midtrans
    public function callback(Request $request)
    {
        \Log::info('Midtrans Webhook Diterima', [
            'body' => $request->all(),
            'headers' => $request->headers->all(),
        ]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [],
        ];

        $payload = $request->all();

        if (empty($payload)) {
            try {
                $notification = new Notification();
                $payload = [
                    'transaction_status' => $notification->transaction_status,
                    'payment_type'       => $notification->payment_type,
                    'order_id'           => $notification->order_id,
                    'fraud_status'       => $notification->fraud_status,
                ];
            } catch (\Exception $e) {
                \Log::error('Midtrans Notification Error: ' . $e->getMessage());
                return response()->json(['message' => 'Invalid notification'], 400);
            }
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $paymentType       = $payload['payment_type'] ?? null;
        $orderId           = $payload['order_id'] ?? null;
        $fraudStatus       = $payload['fraud_status'] ?? null;

        \Log::info('Midtrans Webhook Data', compact('transactionStatus', 'paymentType', 'orderId', 'fraudStatus'));

        if (!$orderId) {
            return response()->json(['message' => 'Order ID missing'], 400);
        }

        $order = Order::where('midtrans_order_id', $orderId)->first();

        if (!$order) {
            \Log::warning('Midtrans Webhook: Order tidak ditemukan', ['order_id' => $orderId]);
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($transactionStatus === 'capture') {
            if ($paymentType === 'credit_card') {
                if ($fraudStatus === 'challenge') {
                    $order->update(['status' => 'pending']);
                } else {
                    $order->update([
                        'status'         => 'paid',
                        'paid_at'        => now(),
                        'payment_method' => $paymentType,
                    ]);
                }
            }
        } elseif ($transactionStatus === 'settlement') {
            $order->update([
                'status'         => 'paid',
                'paid_at'        => now(),
                'payment_method' => $paymentType,
            ]);
        } elseif ($transactionStatus === 'pending') {
            $order->update(['status' => 'pending']);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $order->update(['status' => 'cancelled']);
        }

        \Log::info('Midtrans Webhook: Status order diupdate', [
            'order_code' => $order->order_code,
            'new_status' => $order->fresh()->status,
        ]);

        return response()->json(['message' => 'OK']);
    }
}
