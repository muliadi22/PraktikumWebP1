<div class="row g-3">
    <div class="col-md-4">
        <label for="code" class="form-label">Kode Barang <span class="text-danger">*</span></label>
        <input type="text" id="code" name="code" value="{{ old('code', $product->code) }}"
               @class(['form-control', 'is-invalid' => $errors->has('code')]) maxlength="30" required>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="name" class="form-label">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
               @class(['form-control', 'is-invalid' => $errors->has('name')]) maxlength="150" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
        <select id="category_id" name="category_id" @class(['form-select', 'is-invalid' => $errors->has('category_id')]) required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
        <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" list="daftar-satuan"
               @class(['form-control', 'is-invalid' => $errors->has('unit')]) maxlength="20" required>
        <datalist id="daftar-satuan">
            <option value="pcs"></option>
            <option value="kg"></option>
            <option value="liter"></option>
            <option value="dus"></option>
        </datalist>
        @error('unit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="price" class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="100"
               @class(['form-control', 'is-invalid' => $errors->has('price')]) required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0"
               @class(['form-control', 'is-invalid' => $errors->has('stock')]) required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label">Gambar (jpg, png, webp, maks. 2 MB)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               @class(['form-control', 'is-invalid' => $errors->has('image')])>
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($product->image_url)
            <div class="mt-2">
                <img src="{{ $product->image_url }}" alt="Gambar saat ini" class="rounded border" width="96">
                <div class="form-text">Biarkan kosong bila tidak ingin mengganti gambar.</div>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  @class(['form-control', 'is-invalid' => $errors->has('description')])>{{ old('description', $product->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>