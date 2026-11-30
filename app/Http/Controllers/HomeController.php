<?php

namespace App\Http\Controllers;

use App\Models\Card;

class HomeController extends Controller
{
    public function beranda()
    {
        $totalCard = Card::count();
        return view('user.home', compact('totalCard'));
    }

    public function grupCard()
    {
        // Card terbaru tampil paling atas
        $card = Card::with('grup')->latest()->get();

        return view('user.card.grup', compact('card'));
    }
}