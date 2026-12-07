<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
 
class OrderController extends Controller
{

    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->q, fn ($query, $cari) => $query->where('kode_order', 'like', "%{$cari}%")->orWhere('name', 'like', "%{$cari}%")->orwhere('user_id','like',"%{$cari}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();
 
        return view('admin.order.index', compact('orders'));
    }
 
    public function create()
    {
        $order = new Order();
    
        return view('admin.order.create', compact('order'));
    }
 
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Order::create($data);

        return redirect()->route('admin.order.index')
            ->with('success', 'Order berhasil ditambahkan.');
    }

    /**
     * Aturan validasi yang dipakai bersama oleh store() dan update().
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'kode_order'      => 'required|string|max:50',
            'name'            => 'required|string|max:150',
            'email'           => 'required|email|max:150',
            'phone'           => 'required|string|max:20',
            'alamat'          => 'required|string|max:500',
            'user_id'         => 'nullable|exists:users,id',
            'nama_member'     => 'nullable|string|max:150',
            'quantity'        => 'required|integer|min:1',
            'harga'           => 'required|numeric|min:0',
            'image_url'       => 'nullable|string|max:255',
            'card_code'       => 'nullable|string|max:100',
            'payment_status'  => 'required|string|max:50',
            'delivery_status' => 'required|string|max:50',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'email'    => ':attribute harus berupa alamat email yang valid.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'numeric'  => ':attribute harus berupa angka.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'exists'   => ':attribute yang dipilih tidak valid.',
        ], [
            'kode_order'      => 'Kode order',
            'name'            => 'Nama',
            'email'           => 'Email',
            'phone'           => 'Nomor telepon',
            'alamat'          => 'Alamat',
            'user_id'         => 'User',
            'nama_member'     => 'Nama member',
            'quantity'        => 'Jumlah',
            'harga'           => 'Harga',
            'image_url'       => 'Gambar',
            'card_code'       => 'Kode kartu',
            'payment_status'  => 'Status pembayaran',
            'delivery_status' => 'Status pengiriman',
        ]);
    }
 
    public function show(Order $order)
    {
        return view('admin.order.show', compact('order'));

    }
 
    public function edit(Order $order)
    {
        return view('admin.order.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $this->validasi($request);

        $order->update($data);

        return redirect()->route('admin.order.index')
            ->with('success', 'Data order berhasil diperbarui.');
    }
 
    public function destroy(Order $order)
    {
        $order->delete();
    
        return redirect()->route('admin.order.index')
            ->with('success', 'Order "' . $order->kode_order . '" berhasil dihapus.');
    }

}
