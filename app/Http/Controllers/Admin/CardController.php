<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;

class CardController extends Controller
{
    public function index()
    {
        // Ambil semua card beserta grupnya, urut berdasarkan nama member
        $card = Card::with('grup')->orderBy('nama_member')->get();

        return view('admin.data-card', compact('card'));
    }
}