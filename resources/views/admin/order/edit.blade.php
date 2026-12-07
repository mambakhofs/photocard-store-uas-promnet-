
@extends('layout.admin')

@section('title', 'Ubah Data Order')
@section('subtitle', 'Perbarui data order yang dipilih')

@section('content')
    <div class="text-start">
        <form action="{{ route('admin.order.update', $order->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.order._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>

                <a href="{{ route('admin.order.index') }}"
                   class="btn-custom btn-custom-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
