
@extends('layout.admin')

@section('title', 'Ubah Data Card')
@section('subtitle', 'Perbarui data card yang dipilih')

@section('content')
    <div class="text-start">
        <form action="{{ route('admin.card.update', $card->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.card._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>

                <a href="{{ route('admin.card.index') }}"
                   class="btn-custom btn-custom-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
