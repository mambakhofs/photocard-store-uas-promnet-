    <div class="col-md-6">
        <label for="code" class="form-label">Code</label>
        <input type="text" id="code" name="code"
               value="{{ old('code', $card->code) }}"
               class="form-control @error('code') is-invalid @enderror">
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="nama_member" class="form-label">Nama Member</label>
        <input type="text" id="nama_member" name="nama_member"
               value="{{ old('nama_member', $card->nama_member) }}"
               class="form-control @error('nama_member') is-invalid @enderror">
        @error('nama_member')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="grup_id" class="form-label">Grup</label>
        <select id="grup_id" name="grup_id"
                class="form-select @error('grup_id') is-invalid @enderror">
            <option value="">-- Pilih grup --</option>
            @foreach ($grup as $item)
                <option value="{{ $item->id }}"
                    @selected(old('grup_id', $card->grup_id) == $item->id)>
                    {{ $item->nama_grup }}
                </option>
            @endforeach
        </select>
        @error('grup_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="album_era" class="form-label">Album / Era</label>
        <input type="text" id="album_era" name="album_era"
               value="{{ old('album_era', $card->album_era) }}"
               class="form-control @error('album_era') is-invalid @enderror">
        @error('album_era')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" id="harga" name="harga" min="0"
               value="{{ old('harga', $card->harga) }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $card->stok) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="supplier_id" class="form-label">Supplier</label>
        <select id="supplier_id" name="supplier_id"
                class="form-select @error('supplier_id') is-invalid @enderror">
            <option value="">-- Pilih Supplier --</option>
            @foreach ($supplier as $item)
                <option value="{{ $item->id }}"
                    @selected(old('supplier_id', $card->supplier_id) == $item->id)>
                    {{ $item->nama_supplier }}
                </option>
            @endforeach
        </select>
        @error('supplier_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

 <div class="col-md-6">
        <label for="gambar" class="form-label">Gambar</label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
 
        @if ($card->exists)
            <img src="{{ $card->gambar_url }}" alt="Gambar {{ $card->nama_member }}"
                 class="img-thumbnail mt-2" style="max-height: 120px;">
        @endif
    </div>
