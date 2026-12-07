<div class="col-md-6">
    <label for="kode_order" class="form-label">Kode Order</label>
    <input type="text" id="kode_order" name="kode_order"
           value="{{ old('kode_order', $order->kode_order) }}"
           class="form-control @error('kode_order') is-invalid @enderror">
    @error('kode_order')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="name" class="form-label">Nama Customer</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $order->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email"
           value="{{ old('email', $order->email) }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="phone" class="form-label">Phone</label>
    <input type="text" id="phone" name="phone"
           value="{{ old('phone', $order->phone) }}"
           class="form-control @error('phone') is-invalid @enderror">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="alamat" class="form-label">Alamat</label>
    <input type="text" id="alamat" name="alamat"
           value="{{ old('alamat', $order->alamat) }}"
           class="form-control @error('alamat') is-invalid @enderror">
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="user_id" class="form-label">User ID</label>
    <input type="number" id="user_id" name="user_id"
           value="{{ old('user_id', $order->user_id) }}"
           class="form-control @error('user_id') is-invalid @enderror">
    @error('user_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="nama_member" class="form-label">Nama Member</label>
    <input type="text" id="nama_member" name="nama_member"
           value="{{ old('nama_member', $order->nama_member) }}"
           class="form-control @error('nama_member') is-invalid @enderror">
    @error('nama_member')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="quantity" class="form-label">Quantity</label>
    <input type="number" id="quantity" name="quantity" min="1"
           value="{{ old('quantity', $order->quantity) }}"
           class="form-control @error('quantity') is-invalid @enderror">
    @error('quantity')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="harga" class="form-label">Harga</label>
    <input type="number" id="harga" name="harga" min="0"
           value="{{ old('harga', $order->harga) }}"
           class="form-control @error('harga') is-invalid @enderror">
    @error('harga')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="image_url" class="form-label">URL Gambar</label>
    <input type="text" id="image_url" name="image_url"
           value="{{ old('image_url', $order->image_url) }}"
           class="form-control @error('image_url') is-invalid @enderror">
    @error('image_url')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="card_code" class="form-label">Kode Card</label>
    <input type="text" id="card_code" name="card_code"
           value="{{ old('card_code', $order->card_code) }}"
           class="form-control @error('card_code') is-invalid @enderror">
    @error('card_code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="payment_status" class="form-label">Payment Status</label>
    <input type="text" id="payment_status" name="payment_status"
           value="{{ old('payment_status', $order->payment_status) }}"
           class="form-control @error('payment_status') is-invalid @enderror">
    @error('payment_status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="delivery_status" class="form-label">Delivery Status</label>
    <select id="delivery_status" name="delivery_status"
            class="form-select @error('delivery_status') is-invalid @enderror">
        @foreach (['Processing', 'Shipped', 'Delivered'] as $status)
            <option value="{{ $status }}"
                @selected(old('delivery_status', $order->delivery_status) === $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('delivery_status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
