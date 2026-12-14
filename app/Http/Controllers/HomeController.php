<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Cart;
use App\Models\User;
use App\Models\Order;

use Session;
use Stripe;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function beranda()
    {
        $card= Card::paginate(6);
        $totalCard = Card::count();
        return view('user.home', compact('totalCard', 'card'));
    }

    public function grupCard()
    {
        // Card terbaru tampil paling atas
        $card = Card::with('grup')->latest()->get();

        return view('user.card.grup', compact('card'));
    }

    public function cardDetails($id)
    {
        $card = Card::find($id);
        return view('user.card_details', compact('card'));
    }

    public function addToCart(Request $request, $id)
    {
        if (! Auth::check()) {
            return redirect('login');
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $card = Card::findOrFail($id);

        if ($card->stok < $request->quantity) {
            return redirect()->back()->with('error', 'Stok Habis!');
        }

        $cart = new Cart();
        $cart->name = $user->name;
        $cart->email = $user->email;
        $cart->nama_member = $card->nama_member;
        $cart->quantity = $validated['quantity'];
        $cart->harga = $card->harga;
        $cart->image_url = $card->gambar_url;
        $cart->card_code = $card->code;
        $cart->user_id = $user->id;
        $cart->save();

        return redirect()->back();
    }

    public function showCart()
    {

        if(Auth::id())
        {
            $id = Auth::user()->id;
            $cart= Cart::where('user_id', '=',  $id)->get(); //mengambil data keranjang yang punya user_id sama dengan id yang sedang login
            return view('user.showcart', compact('cart'));
        }
        else
        {
            return redirect('login');
        }
    }

    public function removeCart($id)
    {
        $cart= Cart::find($id);

        $cart->delete();

        return redirect()->back();
    }

    public function cash_order()
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang Anda kosong.');
        }

        try {
            DB::transaction(function () use ($user, $cartItems) {
                foreach ($cartItems as $cartItem) {
                    //mencari code yg ada di card dan mencocokkan dgn card_code di cartItems
                    $card = Card::where('code', $cartItem->card_code)->first();

                    if (! $card) {
                        throw new \RuntimeException('Produk tidak ditemukan.'); //kalau code dengan card_code tdk cocok
                    }

                    $stockReduced = Card::reduceStockByIdWithLock( //untuk pengurangan stok card 
                        $card->id,
                        $cartItem->quantity
                    );

                    if (! $stockReduced) {
                        throw new \RuntimeException('Stok tidak mencukupi untuk ' . $cartItem->nama_member . '.');
                    }

                    $order = new Order();
                    $order->kode_order = 'COD-' . now()->format('YmdHis') . '-' . $cartItem->id;
                    $order->name = $cartItem->name;
                    $order->email = $cartItem->email;
                    $order->user_id = $user->id;
                    $order->nama_member = $cartItem->nama_member;
                    $order->quantity = $cartItem->quantity;
                    $order->harga = $cartItem->harga;
                    $order->image_url = $cartItem->image_url;
                    $order->card_code = $cartItem->card_code;
                    $order->payment_status = 'COD';
                    $order->delivery_status = 'Processing';
                    $order->save();

                    $cartItem->delete();
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('message', 'Pesanan Anda telah diterima. Terima Kasih sudah berbelanja di Binggo Card.');
    }

    public function cardSearch(Request $request)
    {
        $cari = $request->search;
        $totalCard = Card::count();
        $card = Card::where('nama_member', 'LIKE', "%$cari%")->paginate(6);

        return view('user.home', compact('card', 'totalCard'));
    }
}