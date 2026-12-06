<?php

namespace App\Http\Controllers;

use App\Models\Cart;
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
        Config::$isProduction = (bool) config('midtrans.is_production');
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
                'name'     => substr($item->nama_member, 0, 50),
            ];
        }

        $this->initMidtrans();

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $totalHarga,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
                'phone'      => $user->phone ?? '081234567890',
            ],
            'item_details' => $itemDetails,
            'callbacks'    => [
                'finish' => route('payment.finish'),
            ],
        ];

        try {
            // 1. Minta Payment Link ke Midtrans DULU
            $paymentUrl = Snap::createTransaction($params)->redirect_url;

            // 2. Jika Midtrans berhasil, baru simpan Order & hapus Cart
            DB::transaction(function () use ($user, $cartItems, $midtransOrderId, $kodeOrder) {
                foreach ($cartItems as $item) {
                    Order::create([
                        'midtrans_order_id' => $midtransOrderId,
                        'kode_order'        => $kodeOrder,
                        'name'              => $user->name,
                        'email'             => $user->email,
                        'phone'             => $user->phone ?? '081234567890',
                        'alamat'            => $user->address ?? $user->alamat ?? '-',
                        'user_id'           => $user->id,
                        'nama_member'       => $item->nama_member,
                        'quantity'          => (int) $item->quantity,
                        'harga'             => (int) $item->harga,
                        'image_url'         => $item->image_url ?? null,
                        'card_code'         => $item->card_code ?? null,
                        'payment_status'    => 'Paid',
                        'delivery_status'   => 'processing',
                    ]);
                }

                Cart::where('user_id', $user->id)->delete();
            });

            return redirect()->away($paymentUrl);
        } catch (\Exception $e) {
            return redirect()->back()->with('message', 'Gagal membuat pembayaran Midtrans: ' . $e->getMessage());
        }
    }

    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash(
            'sha512',
            $request->order_id . $request->status_code . $request->gross_amount . $serverKey
        );

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orders = Order::where('midtrans_order_id', $request->order_id);
        if (! $orders->exists()) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $status = $request->transaction_status;

        if ($status === 'capture' || $status === 'settlement') {
            $orders->update(['payment_status' => 'paid']);
        } elseif ($status === 'pending') {
            $orders->update(['payment_status' => 'pending']);
        } elseif (in_array($status, ['deny', 'cancel'], true)) {
            $orders->update(['payment_status' => 'failed']);
        } elseif ($status === 'expire') {
            $orders->update(['payment_status' => 'expired']);
        }

        return response()->json(['message' => 'OK']);
    }

    public function finish(Request $request)
    {
        return redirect()->route('user.beranda')
            ->with('message', 'Pembayaran diproses. Silakan cek status pesanan Anda.');
    }
}