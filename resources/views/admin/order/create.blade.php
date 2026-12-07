@extends('layout.admin')

@section('title', 'Card Order')
@section('subtitle', 'Isi formulir berikut untuk mengubah order')

@section('content')

    <div class="text-start">
        @include('admin._alert')

        <form action="{{ route('admin.order.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.order._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>

                <a href="{{ route('admin.order.index') }}"
                   class="btn-custom btn-custom-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection