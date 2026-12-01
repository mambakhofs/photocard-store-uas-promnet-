<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Grup;
use Illuminate\Http\Request;
 
class GrupController extends Controller
{
    public function index()
    {
        // withCount menambah kolom jumlah card per grupnya
        $grup = Grup::withCount('card')->orderBy('nama_grup')->get();
 
        return view('admin.grup.index', compact('grup'));
    }
 
    public function create()
    {
        $grup = new Grup();
 
        return view('admin.grup.create', compact('grup'));
    }
 
    public function store(Request $request)
    {
        Grup::create($this->validasi($request));
 
        return redirect()->route('admin.grup.index')
            ->with('success', 'Grup berhasil ditambahkan.');
    }
 
    public function edit(Grup $grup)
    {
        return view('admin.grup.edit', compact('grup'));
    }
 
    public function update(Request $request, Grup $grup)
    {
        $grup->update($this->validasi($request));
 
        return redirect()->route('admin.grup.index')
            ->with('success', 'Grup berhasil diperbarui.');
    }
 
    public function destroy(Grup $grup)
    {
        $grup->delete();   // card pada grup ini ikut terhapus
 
        return redirect()->route('admin.grup.index')
            ->with('success', 'Grup "' . $grup->nama_grup . '" berhasil dihapus.');
    }
 
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_grup' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama_grup' => 'Nama grup',
        ]);
    }
}

