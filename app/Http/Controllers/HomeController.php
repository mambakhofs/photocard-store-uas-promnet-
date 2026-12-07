<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Cart;
use App\Models\User;
use App\Models\Order;

use Session;
use Stripe;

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
        if(Auth::id())
        {
            $user = Auth::user();
            $card = Card::find($id);
            $cart = new Cart();
            $cart->name=$user->name;
            $cart->email=$user->email;
            $cart->phone=$request->phone;
            $cart->alamat=$request->alamat;
            $cart->nama_member=$card->nama_member;
            $cart->quantity=$request->quantity;
            $cart->harga=$card->harga;
            $cart->image_url=$card->gambar_url;
            $cart->card_code=$card->code;
            $cart->user_id=$user->id;
            $cart->save(); 

            return redirect()->back();
        }
        else
        {
            return redirect('login');
        }
    }

    public function showCart()
    {

        if(Auth::id())
        {
            $id = Auth::user()->id;
            $cart= Cart::where('user_id', '=',  $id)->get();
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
        $userid = $user->id;
        $data = Cart::where('user_id', '=',  $userid)->get();

        foreach ($data as $cartItem)
        {
            $order = new Order();
            $order->name=$cartItem->name;
            $order->email=$cartItem->email;
            $order->phone=$cartItem->phone;
            $order->alamat=$cartItem->alamat;
            $order->user_id=$cartItem->user_id;
            $order->nama_member=$cartItem->nama_member;
            $order->quantity=$cartItem->quantity;
            $order->harga=$cartItem->harga;
            $order->image_url=$cartItem->image_url;
            $order->card_code=$cartItem->card_code;
            $order->payment_status='COD';
            $order->delivery_status='Processing';
            $order->save();

            $cartItem->delete();
        }

        return redirect()->back()->with('message', 'Pesanan Anda telah diterima. Terima Kasih sudah berbelanja di Binggo Card.');
    }
 }