@extends('layout.admin')
 
@section('title', 'Data Order')
@section('subtitle', 'Order yang dilakukan oleh customer')
 
@section('content')
  @include('admin._alert')
 
  <form action="{{ route('admin.order.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}"
            class="form-control" placeholder="Cari nama order...">
        <button type="submit" class="btn-custom btn-custom-primary">
        <i class="bi bi-search"></i> Cari
        </button>
    </form> <br>
  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Order</th>
            <th>Nama Customer</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Alamat</th>
            <th>User ID</th>
            <th>Nama Member</th>
            <th>Quantity</th>
            <th>Harga</th>
            <th>Gambar</th>
            <th>Kode Card</th>
            <th>Payment Status</th>
            <th>Delivery Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($orders as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->kode_order }}</td>
              <td class="table-product-name">{{ $item->name }}</td>
              <td class="table-product-name">{{ $item->email }}</td>
              <td class="table-product-name">{{ $item->phone }}</td>
              <td class="table-product-name">{{ $item->alamat }}</td>
              <td class="table-product-name">{{ $item->user_id }}</td>
              <td class="table-product-name">{{ $item->nama_member }}</td>
              <td class="table-product-name">{{ $item->quantity }}</td>
              <td class="table-product-name">{{ $item->harga }}</td>
              <td class="table-product-name">
                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" width="50">
              </td>
              <td class="table-product-name">{{ $item->card_code }}</td>
              <td class="table-product-name">{{ $item->payment_status }}</td>
              <td class="table-product-name">{{ $item->delivery_status }}</td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.order.show', $item) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                  <a href="{{ route('admin.order.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.order.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus order ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center">Belum ada kategori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $orders->links() }}
  </div>
@endsection