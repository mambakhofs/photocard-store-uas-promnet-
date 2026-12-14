<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $supplier = Supplier::query()
            ->withCount('cards')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_supplier', 'like', "%{$cari}%")
            ->orWhere('email', 'like', "%{$cari}%"))
            ->orderBy('nama_supplier')
            ->paginate(5);

        return view('admin.supplier.index', compact('supplier'));
    }

    public function create()
    {
        $supplier = new Supplier();

        return view('admin.supplier.create', compact('supplier'));
    }

    public function store(Request $request)
    {
        Supplier::create($this->validasi($request));

        return redirect()->route('admin.supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validasi($request, $supplier->id));

        return redirect()->route('admin.supplier.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();   // card pada supplier ini ikut terhapus

        return redirect()->route('admin.supplier.index')
            ->with('success', 'Supplier "' . $supplier->nama_supplier . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_supplier' => [
                'required',
                'string',
                'max:150',
            ],
            'email'  => 'nullable|email|max:150',
            'alamat' => 'nullable|string|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'email'    => ':attribute harus berupa alamat email yang valid.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'unique'   => ':attribute sudah terdaftar.',
        ], [
            'nama_supplier' => 'Nama supplier',
            'email'         => 'Email',
            'alamat'        => 'Alamat',
        ]);
    }
}