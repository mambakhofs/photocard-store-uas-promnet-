<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Card;
use App\Models\Supplier;
use App\Models\Grup;

class CardController extends Controller
{
    public function index(Request $request)
    {
        $card = Card::with('grup')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_member', 'like', "%{$cari}%")->orWhere('supplier', 'like', "%{$cari}%"))
            ->orderBy('nama_member')
            ->paginate(10);
    
        return view('admin.data-card', compact('card'));
    }

    
    public function create()
    {
        $grup = Grup::orderBy('nama_grup')->get();
        $card = new Card();
        $supplier = Supplier::orderBy('nama_supplier')->get();
    
        return view('admin.card.create', compact('grup', 'card', 'supplier'));
    }
 
    public function store(Request $request)  //proses menyimpan data baru ke database 
    {
        $data = $this->validasi($request);
    
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        Card::create($data);

        return redirect()->route('admin.card.index')
            ->with('success', 'Photocard berhasil ditambahkan.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'grup_id'     => 'required|exists:grup,id',
            'code'        => 'required|string|max:50',
            'nama_member' => 'required|string|max:100',
            'album_era'   => 'required|string|max:150',
            'harga'       => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stok'        => 'required|integer|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ], [
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => 'Format :attribute harus jpg, jpeg, png, atau webp.',
            'exists'   => ':attribute yang dipilih tidak valid.',
        ], [
            'grup_id'     => 'Grup',
            'code'        => 'Code',
            'nama_member' => 'Nama member',
            'album_era'   => 'Album / Era',
            'harga'       => 'Harga',
            'gambar'      => 'Gambar',
            'stok'        => 'Stok',
            'supplier_id' => 'Supplier',
        ]);

        $data['nama_grup'] = Grup::find($data['grup_id'])->nama_grup;
        $data['supplier'] = Supplier::find($data['supplier_id'])->nama_supplier;

        return $data;
    }

    public function show(Card $card)
    {
        return view('admin.card.show', compact('card'));
    }

    public function edit(Card $card)
    {
        $grup = Grup::orderBy('nama_grup')->get();
        $supplier = Supplier::orderBy('nama_supplier')->get();

        return view('admin.card.edit', compact('card', 'grup', 'supplier'));
    }

    public function update(Request $request, Card $card)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($card);

            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        $card->update($data);

        return redirect()->route('admin.card.index')
            ->with('success', 'Data card berhasil diperbarui.');
    }

    public function destroy(Card $card)
    {
        $this->hapusGambar($card);

        $card->delete();

        return redirect()->route('admin.card.index')
            ->with('success', 'Card "' . $card->code . '" berhasil dihapus.');
    }

    private function hapusGambar(Card $card): void
    {
        // mengedit atau menghapus gambar pada public
        if ($card->gambar && ! str_starts_with($card->gambar, 'cards/')) {
            Storage::disk('public')->delete($card->gambar);
        }
    }
}