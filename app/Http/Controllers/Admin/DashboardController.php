<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Grup;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCard = Card::count();
        $cardTersedia = Card::where('stok', '>', 0)->count();
        $cardHabis = Card::where('stok', 0)->count();
        $totalGrup = Grup::count();

        return view('admin.dashboard', compact(
            'totalCard',
            'cardTersedia',
            'cardHabis',
            'totalGrup'
        ));
    }
}