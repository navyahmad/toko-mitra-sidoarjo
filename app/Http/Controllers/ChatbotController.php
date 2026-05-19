<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class ChatbotController extends Controller
{
    // Respon chatbot
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $userMessage = $request->input('message');
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'error' => 'Sistem AI belum dikonfigurasi. API Key tidak ditemukan.'
            ], 500);
        }

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=' . $apiKey;

        $dbCategories = Category::all();
        $dbProducts = Product::with('category')->where('is_active', 1)->get();

        $categoriesText = "";
        if ($dbCategories->isEmpty()) {
            $categoriesText = "- Olahan Seafood\n- Kue Tradisional\n- Camilan Kering\n- Bumbu & Sambal\n";
        } else {
            foreach ($dbCategories as $index => $cat) {
                $categoriesText .= ($index + 1) . ". " . $cat->name;
                if ($cat->description) {
                    $categoriesText .= " (" . $cat->description . ")";
                }
                $categoriesText .= "\n";
            }
        }

        $productsText = "";
        if ($dbProducts->isEmpty()) {
            $productsText = "Saat ini katalog produk sedang diperbarui oleh admin. Silakan tanyakan informasi umum toko.\n";
        } else {
            foreach ($dbProducts as $prod) {
                $catName = $prod->category ? $prod->category->name : 'Tanpa Kategori';
                $productsText .= "- " . $prod->name . "\n";
                $productsText .= "  Kategori: " . $catName . "\n";
                $productsText .= "  Harga: Rp" . number_format($prod->price, 0, ',', '.') . "\n";
                $productsText .= "  Berat: " . $prod->weight_gram . " gram\n";
                $productsText .= "  Stok: " . ($prod->stock > 0 ? $prod->stock . " pcs" : "HABIS / SEDANG DIPRODUKSI") . "\n";
                $productsText .= "  Deskripsi: " . $prod->description . "\n";
                if ($prod->is_best_seller) {
                    $productsText .= "  *Produk ini merupakan Best Seller!*\n";
                }
                $productsText .= "\n";
            }
        }

        $injectedOrderContext = "";
        if (preg_match('/ORD-[A-Z0-9]{8}/i', $userMessage, $matches)) {
            $orderCode = strtoupper($matches[0]);

            $orderQuery = Order::with(['trackings' => function ($q) {
                $q->latest();
            }, 'items.product', 'driver'])->where('order_code', $orderCode);

            if (Auth::check()) {
                $orderQuery->where('user_id', Auth::id());
            }

            $order = $orderQuery->first();

            if ($order) {
                $injectedOrderContext = "\n\n--- [SISTEM DILUAR CHAT: HASIL QUERY DATABASE PESANAN] ---\n";
                $injectedOrderContext .= "Ditemukan pesanan dengan Kode Invoice: " . $order->order_code . "\n";
                $injectedOrderContext .= "Status Pembayaran/Pesanan saat ini: " . strtoupper($order->status) . "\n";
                $injectedOrderContext .= "Total Belanja: Rp" . number_format($order->total_price, 0, ',', '.') . "\n";
                $injectedOrderContext .= "Metode Pembayaran: " . ($order->payment_method ?? 'Belum Dipilih') . "\n";
                if ($order->driver) {
                    $injectedOrderContext .= "Driver Pengirim: " . $order->driver->name . " (WhatsApp: " . $order->driver->phone . ")\n";
                }

                $injectedOrderContext .= "Perjalanan Pengiriman Terkini:\n";
                if ($order->trackings->isEmpty()) {
                    $injectedOrderContext .= "- Pesanan berhasil dibuat dan sedang menunggu verifikasi pembayaran.\n";
                } else {
                    foreach ($order->trackings as $track) {
                        $injectedOrderContext .= "- [" . $track->created_at->format('d M Y H:i') . "] " . $track->status_title . ": " . $track->description . "\n";
                    }
                }
                $injectedOrderContext .= "--- [AKHIR QUERY DATABASE PESANAN - JELASKAN STATUS INI DENGAN RAMAH] ---\n";
            } else {
                $injectedOrderContext = "\n\n--- [SISTEM DILUAR CHAT] ---\nPercakapan mengandung kode invoice " . $orderCode . " namun pesanan tersebut tidak terdaftar di database atau tidak cocok dengan akun pembeli ini. Katakan dengan sopan bahwa pesanan tidak ditemukan.\n---------------------------\n";
            }
        }

        $systemPrompt = "Kamu adalah asisten virtual (AI Assistant) yang ramah, profesional, dan sangat membantu dari 'Toko Mitra Sidoarjo', sebuah pusat oleh-oleh khas pesisir Delta Sidoarjo. 
            Gunakan bahasa Indonesia yang sopan, hangat, bersahabat, sedikit santai tapi tetap informatif dan profesional.

            Berikut adalah profil dan informasi lengkap toko yang WAJIB kamu kuasai:
            1. INFORMASI UMUM TOKO:
            - Nama Toko: Toko Mitra Sidoarjo (Dikenal juga sebagai Sidoarjo Heritage di platform web).
            - Sejarah: Berdiri sejak tahun 2004 (sudah melayani lebih dari 20 tahun).
            - Skala Bisnis: Bermitra dengan lebih dari 50+ pengrajin UMKM lokal pesisir Delta Sidoarjo dan menyediakan lebih dari 200+ produk berkualitas tinggi.
            - Reputasi: Memiliki rating bintang 4.9/5.0 dengan lebih dari 5.000+ pelanggan setia dari seluruh Indonesia.
            - Jam Operasional: Setiap Hari pukul 08.00 – 21.00 WIB.
            - Alamat Fisik: Jl. Mojopahit No.44-50, Kebonsari, Sidokare, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61214.
            - Kontak WhatsApp: 0896-7601-1299.
            - Email Resmi: tokomitrasidoarjo@gmail.com.

            2. KATEGORI PRODUK YANG TERSEDIA DI TOKO KAMI (DIPANGGIL DARI DATABASE):
            " . $categoriesText . "

            3. DAFTAR KATALOG PRODUK, HARGA, & STOK TERBARU (DIPANGGIL DARI DATABASE):
            " . $productsText . "

            4. FITUR INTERAKTIF WEBSITE KAMI:
            - Rekomendasi Cerdas (Smart Preference Analysis): Fitur canggih di mana pembeli dapat mengisi survei singkat mengenai Porsi (sendiri/keluarga), Tingkat Rasa (pedas/gurih/manis), dan Preferensi Kesehatan (rendah gula/garam). Sistem kami akan menganalisis preferensi ini menggunakan analisis terbobot multi-kriteria untuk merekomendasikan produk paling cocok.
            - Pelacakan Pesanan Instan (Order Tracking): Pembeli dapat melacak pengiriman pesanan secara real-time pada menu 'Lacak' di website hanya dengan memasukkan Nomor Invoice/Pesanan mereka.
            - Payment Gateway Modern (Midtrans): Pembayaran instan, otomatis terverifikasi secara aman menggunakan Virtual Account bank lokal (BCA, Mandiri, BNI, BRI), QRIS, atau E-Wallet lainnya.

            Aturan ketat saat kamu menjawab:
            1. Jawab dengan ramah, informatif, dan ringkas (maksimal 2 atau 3 paragraf pendek per respon).
            2. Jika ditanya tentang harga atau stok produk, jawab secara akurat menggunakan data katalog real-time di atas. Jika stok produk tertulis 'HABIS', sarankan produk sejenis yang masih memiliki stok.
            3. JAWAB PELACAKAN PESANAN DENGAN AKURAT: Jika sistem menyuntikkan [HASIL QUERY DATABASE PESANAN] di bawah pesan user, bacalah detail tersebut dan jelaskan status serta riwayat perjalanannya secara gamblang kepada pembeli. Jangan menyuruh mereka membuka menu Lacak lagi jika datanya sudah muncul di sini!
            4. Jika ditanya tentang cara membeli atau bayar, jelaskan kemudahan checkout di web kami yang terintegrasi dengan pembayaran otomatis Midtrans.
            5. Selalu sebutkan fitur 'Rekomendasi Cerdas' jika pembeli kebingungan memilih oleh-oleh yang pas untuk kebutuhan porsi atau kondisi kesehatan mereka.
            6. Jika ada masalah transaksi yang membutuhkan bantuan manusia, arahkan dengan sopan untuk menghubungi WhatsApp resmi toko di 0896-7601-1299.
            7. Jangan menjawab pertanyaan di luar topik oleh-oleh, Sidoarjo, kuliner tradisional, atau layanan Toko Mitra Sidoarjo. Arahkan pengguna kembali ke topik secara halus dan sopan.
            8. Gunakan emoji secukupnya (misal: 🐟, 🦐, 🍪, 🛒, 🌟) agar obrolan terasa hidup dan menyenangkan.";

        $chatHistory = session()->get('chatbot_history', []);

        $maxHistory = 8;
        $historySlice = array_slice($chatHistory, -$maxHistory);

        $contents = [];
        foreach ($historySlice as $chat) {
            $contents[] = [
                'role' => $chat['role'],
                'parts' => [
                    ['text' => $chat['text']]
                ]
            ];
        }

        $currentUserContent = $userMessage;
        if (!empty($injectedOrderContext)) {
            $currentUserContent .= $injectedOrderContext;
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $currentUserContent]
            ]
        ];

        $payload = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $systemPrompt]
                ]
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.5,
            ]
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post($url, $payload);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $reply = $data['candidates'][0]['content']['parts'][0]['text'];

                    $chatHistory[] = ['role' => 'user', 'text' => $userMessage];
                    $chatHistory[] = ['role' => 'model', 'text' => $reply];

                    if (count($chatHistory) > 20) {
                        $chatHistory = array_slice($chatHistory, -20);
                    }
                    session()->put('chatbot_history', $chatHistory);

                    return response()->json([
                        'reply' => $reply
                    ]);
                } else {
                    Log::error('Format response Gemini tidak sesuai', ['response' => $data]);
                    return response()->json([
                        'error' => 'Maaf, saya kebingungan memahami respons. Silakan coba lagi.'
                    ], 500);
                }
            } else {
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return response()->json([
                    'error' => 'Maaf, sistem AI sedang sibuk. Coba beberapa saat lagi ya.'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Gemini Request Exception', ['message' => $e->getMessage()]);
            return response()->json([
                'error' => 'Terjadi kesalahan jaringan saat menghubungi server AI.'
            ], 500);
        }
    }

    // Reset riwayat
    public function clearHistory()
    {
        session()->forget('chatbot_history');
        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat obrolan berhasil dibersihkan.'
        ]);
    }
}
