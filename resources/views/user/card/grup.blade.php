@extends('layout.user')

@section('title', 'Katalog Card')

@section('content')
    <section id="blog">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="slbl">Katalog Photocard</span>
                <h2 class="stitle">Our Latest <span>Photo</span> Card</h2>
                <div class="sline"></div>
            </div>

            <div class="row g-4">
                @forelse ($card as $item)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                        <div class="blcard">
                            <div class="blimg">
                                <img src="{{ asset('assetsUser/img/' . $item->gambar) }}" alt="{{ $item->nama_member }}" />
                                <div class="bldatebdg">
                                    @if ($item->stok > 0)
                                        <span class="bd">{{ $item->stok }}</span>
                                        <span class="bm">Stok</span>
                                    @else
                                        <span class="bd">0</span>
                                        <span class="bm">Habis</span>
                                    @endif
                                </div>
                            </div>
                            <div class="blbody">
                                <div class="bltag">{{ $item->grup->nama_grup }}</div>
                                <div class="bltit">
                                    <a href="#">{{ $item->nama_member }}</a>
                                </div>
                                <div class="blmeta">
                                    <span><i class="fas fa-tag"></i> {{ $item->code }} - {{ $item->album_era }}</span>
                                </div>
                                <div class="blmeta">
                                    <span><i class="fas fa-money-bill-wave"></i> Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>
                                @if ($item->stok > 0)
                                    <span class="blmore text-success">Status - Tersedia ({{ $item->stok }})</span>
                                @else
                                    <span class="blmore text-danger">Status - Habis</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Belum ada card pada katalog.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection