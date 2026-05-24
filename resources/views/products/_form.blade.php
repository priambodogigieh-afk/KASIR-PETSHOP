@csrf
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-semibold" for="code">Kode Produk</label>
        <input class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $product->code) }}" required>
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-semibold" for="name">Nama Produk</label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold" for="category">Kategori</label>
        <input class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $product->category) }}" list="category-options" required>
        <datalist id="category-options">
            <option value="Pet Food">
            <option value="Accessories">
            <option value="Medicine">
            <option value="Toys">
            <option value="Grooming">
        </datalist>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold" for="price">Harga</label>
        <input class="form-control @error('price') is-invalid @enderror" id="price" name="price" type="number" min="0" step="100" value="{{ old('price', $product->price) }}" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold" for="stock">Stok</label>
        <input class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" required>
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold" for="description">Deskripsi</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="d-flex justify-content-end gap-2 mt-4">
    <a class="btn btn-light" href="{{ route('products.index') }}">Batal</a>
    <button class="btn btn-primary fw-semibold" type="submit">{{ $submitLabel }}</button>
</div>
