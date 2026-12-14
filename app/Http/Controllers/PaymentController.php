<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Card;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    private function initMidtrans(): void
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = (bool) config('midtrans.is_sanitized');
        Config::$is3ds        = (bool) config('midtrans.is_3ds');
    }

   public function payWithCard(Request $request)
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->get();
        $totalHarga = 0;
        $itemDetails = [];
        $midtransOrderId = 'BINGGO-' . $user->id . '-' . time();
        $kodeOrder       = 'ORD-' . strtoupper(uniqid());

        foreach ($cartItems as $item) {
            $harga = (int) $item->harga;
            $qty   = (int) $item->quantity;
            $totalHarga += $harga * $qty;

            $itemDetails[] = [
                'id'       => (string) $item->id,
                'price'    => $harga,
                'quantity' => $qty,
                'name'     => $item->nama_member,
            ];
            $card = Card::where('code', $item->card_code)->first();
                if (!$card) {
                    return redirect()->back()
                        ->with('message', 'Produk tidak ditemukan: ' . $item->nama_member);
                }

                if ($card->stok < (int) $item->quantity) {
                    return redirect()->back()
                        ->with('message', 'Stok tidak mencukupi untuk: ' . $item->nama_member);
                }
            }

        //membuat detail transaksi pada midtrans 
        $this->initMidtrans();

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $totalHarga,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
            ],
            'item_details' => $itemDetails,
            'callbacks'    => [
                'finish' => route('payment.finish'),
            ],
        ];

        try {
            // 1. Minta Payment Link ke Midtrans dulu
            $paymentUrl = Snap::createTransaction($params)->redirect_url;

            // 2. Jika link paymentMidtrans berhasil orderan akan masuk ke database dan hapus Cart
            DB::transaction(function () use ($user, $cartItems, $midtransOrderId, $kodeOrder) {
                foreach ($cartItems as $item) {
                    //mengunci orderan berupa kode card agar tdk terjadi perebutan barang. 
                    //kode card akan dikunci sehingga user berhasil payment
                $card = Card::where('code', $item->card_code)
                    ->lockForUpdate()
                    ->first();

                if (!$card) {
                    throw new \Exception('Produk tidak ditemukan: ' . $item->nama_member);
                }
                    
                $stockReduced = Card::reduceStockByIdWithLock(
                        $card->id,
                        $item->quantity
                );

                if (!$stockReduced) {
                    throw new \Exception('Stok habis untuk: ' . $item->nama_member);
                }
                    Order::create([
                        'midtrans_order_id' => $midtransOrderId,
                        'kode_order'        => $kodeOrder . '-' . $item->id,
                        'name'              => $user->name,
                        'email'             => $user->email,
                        'user_id'           => $user->id,
                        'nama_member'       => $item->nama_member,
                        'quantity'          => $item->quantity,
                        'harga'             => $item->harga,
                        'image_url'         => $item->image_url,
                        'card_code'         => $item->card_code,
                        'payment_status'    => 'Paid',
                        'delivery_status'   => 'Processing',
                    ]);
                }

                Cart::where('user_id', $user->id)->delete();
            });

            //jika gagal pembayaran di midtrans 
            return redirect()->away($paymentUrl);
        } catch (\Exception $e) {
            return redirect()->back()->with('message', 'Gagal membuat pembayaran Midtrans: ' . $e->getMessage());
        }
    }

    //laravel menerima notifikasi dari midtrans dan akan diarahkan ke halaman midtrans 
    public function callback(Request $request)
    {
        //keamanan
        $serverKey = config('midtrans.server_key');
        $hashed = hash(
            'sha512',
            $request->order_id . $request->status_code . $request->gross_amount . $serverKey
        );

        //membandingkan hash dengan signature key
        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        //kalau orderan tdk ditemukan berdasarkan id order midtrans 
        $orders = Order::where('midtrans_order_id', $request->order_id);
        if (! $orders->exists()) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(['message' => 'OK']);
    }

    public function finish(Request $request)
    {
        return redirect()->route('user.beranda')
            ->with('message', 'Pembayaran berhasil. Terima kasih sudah belanja di Binggo Card!');
    }
}