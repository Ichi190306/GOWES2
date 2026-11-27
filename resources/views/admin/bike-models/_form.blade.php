@if ($errors->any())
    <ul class="errors">
        @foreach ($errors->all() as $error)
            <li class="error">{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if ($categories->isEmpty())
    <div class="panel">Buat kategori aktif sebelum menambahkan model sepeda. <a class="secondary-link" href="{{ route('admin.categories.create') }}">Tambah kategori</a></div>
@endif

<form method="POST" enctype="multipart/form-data" action="{{ isset($bikeModel) ? route('admin.bike-models.update', $bikeModel) : route('admin.bike-models.store') }}">
    @csrf
    @isset($bikeModel)
        @method('PUT')
    @endisset
    <div class="form-grid">
        <div class="field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $bikeModel->category_id ?? '') === (string) $category->id)>{{ $category->name }}{{ $category->status === 'inactive' ? ' (nonaktif)' : '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="brand">Merek</label>
            <input id="brand" name="brand" value="{{ old('brand', $bikeModel->brand ?? '') }}" maxlength="100" required>
        </div>
        <div class="field">
            <label for="name">Nama model</label>
            <input id="name" name="name" value="{{ old('name', $bikeModel->name ?? '') }}" maxlength="150" required>
        </div>
        <div class="field span-2">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" maxlength="5000">{{ old('description', $bikeModel->description ?? '') }}</textarea>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="active" @selected(old('status', $bikeModel->status ?? 'active') === 'active')>Aktif</option>
                <option value="inactive" @selected(old('status', $bikeModel->status ?? '') === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="field">
            <label for="image">Gambar utama (JPG, PNG atau WebP, maks. 2 MB)</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </div>
        @isset($bikeModel)
            @if ($bikeModel->image_path)
                <div class="field span-2">
                    <p><strong>Gambar saat ini</strong></p>
                    <img src="{{ asset('storage/'.$bikeModel->image_path) }}" alt="{{ $bikeModel->brand }} {{ $bikeModel->name }}" style="max-width:260px;max-height:180px;object-fit:cover;border-radius:12px">
                    <label><input type="checkbox" name="remove_image" value="1" style="width:auto"> Hapus gambar saat ini</label>
                </div>
            @endif
        @endisset
    </div>
    <p class="muted-text">Tarif sewa berlaku untuk semua model. Gambar disimpan secara lokal; katalog Customer menyembunyikan model dan kategori nonaktif.</p>
    <div class="form-actions">
        <button class="action-link" type="submit" @disabled($categories->isEmpty())>{{ isset($bikeModel) ? 'Simpan perubahan' : 'Buat model sepeda' }}</button>
        <a class="secondary-link" href="{{ route('admin.bike-models.index') }}">Batal</a>
    </div>
</form>
