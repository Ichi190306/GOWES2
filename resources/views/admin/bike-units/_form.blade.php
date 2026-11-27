@if ($errors->any())
    <ul class="errors">
        @foreach ($errors->all() as $error)
            <li class="error">{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if ($bikeModels->isEmpty())
    <div class="panel">Create a bike model before adding physical units. <a class="secondary-link" href="{{ route('admin.bike-models.create') }}">Add bike model</a></div>
@endif

<form method="POST" action="{{ isset($bikeUnit) ? route('admin.bike-units.update', $bikeUnit) : route('admin.bike-units.store') }}">
    @csrf
    @isset($bikeUnit)
        @method('PUT')
    @endisset
    <div class="form-grid">
        <div class="field span-2">
            <label for="bike_model_id">Bike model</label>
            <select id="bike_model_id" name="bike_model_id" required>
                <option value="">Select a model</option>
                @foreach ($bikeModels as $bikeModel)
                    <option value="{{ $bikeModel->id }}" @selected((string) old('bike_model_id', $bikeUnit->bike_model_id ?? '') === (string) $bikeModel->id)>{{ $bikeModel->brand }} {{ $bikeModel->name }} — {{ $bikeModel->category->name }}{{ $bikeModel->status === 'inactive' ? ' (inactive model)' : '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="inventory_code">Inventory code</label>
            <input id="inventory_code" name="inventory_code" value="{{ old('inventory_code', $bikeUnit->inventory_code ?? '') }}" maxlength="50" required>
        </div>
        <div class="field">
            <label for="physical_condition">Physical condition</label>
            <select id="physical_condition" name="physical_condition" required>
                @foreach (['good', 'fair', 'poor'] as $condition)
                    <option value="{{ $condition }}" @selected(old('physical_condition', $bikeUnit->physical_condition ?? 'good') === $condition)>{{ ucfirst($condition) }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status">Operational status</label>
            <select id="status" name="status" required>
                @foreach (['available', 'maintenance', 'inactive'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $bikeUnit->status ?? 'available') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="field span-2">
            <label for="notes">Internal notes (Admin only)</label>
            <textarea id="notes" name="notes" maxlength="2000">{{ old('notes', $bikeUnit->notes ?? '') }}</textarea>
        </div>
    </div>
    <div class="form-actions">
        <button class="action-link" type="submit" @disabled($bikeModels->isEmpty())>{{ isset($bikeUnit) ? 'Save changes' : 'Add bike unit' }}</button>
        <a class="secondary-link" href="{{ route('admin.bike-units.index') }}">Cancel</a>
    </div>
</form>
