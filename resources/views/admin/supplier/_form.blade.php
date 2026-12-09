<div class="mb-4">
  <label for="nama_supplier" class="form-label">Nama Supplier</label>
  <input type="text" id="nama_supplier" name="nama_supplier"
         value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
         class="form-control @error('nama_supplier') is-invalid @enderror">
  @error('nama_supplier')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
<div class="mb-4">
  <label for="email" class="form-label">Email</label>
  <input type="text" id="email" name="email"
         value="{{ old('email', $supplier->email) }}"
         class="form-control @error('email') is-invalid @enderror">
  @error('email')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
<div class="mb-4">
  <label for="alamat" class="form-label">Alamat</label>
  <input type="text" id="alamat" name="alamat"
         value="{{ old('alamat', $supplier->alamat) }}"
         class="form-control @error('alamat') is-invalid @enderror">
  @error('alamat')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>

