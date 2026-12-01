<div class="mb-4">
  <label for="nama_grup" class="form-label">Nama Grup</label>
  <input type="text" id="nama_grup" name="nama_grup"
         value="{{ old('nama_grup', $grup->nama_grup) }}"
         class="form-control @error('nama_grup') is-invalid @enderror">
  @error('nama_grup')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
