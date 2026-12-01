@extends('layout.admin')

@section('title', 'Tambah Card')
@section('subtitle', 'Isi formulir berikut untuk menambah photocard baru')

@section('content')

    <div class="text-start">
        @include('admin._alert')

        <form action="{{ route('admin.card.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            @include('admin.card._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>

                <a href="{{ route('admin.card.index') }}"
                   class="btn-custom btn-custom-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection