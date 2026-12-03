<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Cart;
use App\Models\User;
use App\Models\Order;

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

    public function cod()
    {
        $user = Auth::user();
        $user_id = $user->id;

        $data=Cart::where('user_id', '=',  $user_id)->get();
        
        foreach($data as $data)
            {
                $order = new Order();
                $order->name=$data->name;
                $order->email=$data->email;
                $order->phone=$data->phone;
                $order->alamat=$data->alamat;

                $order->nama_member=$data->nama_member;
                $order->quantity=$data->quantity;
                $order->harga=$data->harga;
                $order->image_url=$data->image_url;
                $order->card_code=$data->card_code;
                $order->user_id=$data->user_id;

                $order->payment_status='COD';
                $order->delivery_status='Processing';

                $order->save();

                $cart_id = $data->id;

                $cart= Cart::find($cart_id);

                $cart->delete();
            }
            return redirect()->back()->with('message', 'Pesanan berhasil dilakukan. Kami akan segera menghubungi kamu!');
    }
}