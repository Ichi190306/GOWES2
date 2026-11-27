@if ($errors->any())
    <ul class="errors">
        @foreach ($errors->all() as $error)
            <li class="error">{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if ($bikeModels->isEmpty())
    <div class="panel">Buat model sepeda sebelum menambahkan unit fisik. <a class="secondary-link" href="{{ route('admin.bike-models.create') }}">Tambah model sepeda</a></div>
@endif

<form method="POST" action="{{ isset($bikeUnit) ? route('admin.bike-units.update', $bikeUnit) : route('admin.bike-units.store') }}">
    @csrf
    @isset($bikeUnit)
        @method('PUT')
    @endisset
    <div class="form-grid">
        <div class="field span-2">
            <label for="bike_model_id">Model sepeda</label>
            <select id="bike_model_id" name="bike_model_id" required>
                <option value="">Pilih model</option>
                @foreach ($bikeModels as $bikeModel)
                    <option value="{{ $bikeModel->id }}" @selected((string) old('bike_model_id', $bikeUnit->bike_model_id ?? '') === (string) $bikeModel->id)>{{ $bikeModel->brand }} {{ $bikeModel->name }} — {{ $bikeModel->category->name }}{{ $bikeModel->status === 'inactive' ? ' (model nonaktif)' : '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="inventory_code">Kode inventaris</label>
            <input id="inventory_code" name="inventory_code" value="{{ old('inventory_code', $bikeUnit->inventory_code ?? '') }}" maxlength="50" required>
        </div>
        <div class="field">
            <label for="physical_condition">Kondisi fisik</label>
            <select id="physical_condition" name="physical_condition" required>
                @foreach (['good', 'fair', 'poor'] as $condition)
                    <option value="{{ $condition }}" @selected(old('physical_condition', $bikeUnit->physical_condition ?? 'good') === $condition)>{{ ['good' => 'Baik', 'fair' => 'Cukup', 'poor' => 'Buruk'][$condition] }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status">Status operasional</label>
            <select id="status" name="status" required>
                @foreach (['available', 'maintenance', 'inactive'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $bikeUnit->status ?? 'available') === $status)>{{ ['available' => 'Tersedia', 'maintenance' => 'Dalam perawatan', 'inactive' => 'Nonaktif'][$status] }}</option>
                @endforeach
            </select>
        </div>
        <div class="field span-2">
            <label for="notes">Catatan internal (khusus Admin)</label>
            <textarea id="notes" name="notes" maxlength="2000">{{ old('notes', $bikeUnit->notes ?? '') }}</textarea>
        </div>
    </div>
    <div class="form-actions">
        <button class="action-link" type="submit" @disabled($bikeModels->isEmpty())>{{ isset($bikeUnit) ? 'Simpan perubahan' : 'Tambah unit sepeda' }}</button>
        <a class="secondary-link" href="{{ route('admin.bike-units.index') }}">Batal</a>
    </div>
</form>
