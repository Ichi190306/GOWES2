@if ($errors->any())
    <ul class="errors">
        @foreach ($errors->all() as $error)
            <li class="error">{{ $error }}</li>
        @endforeach
    </ul>
@endif

@if ($categories->isEmpty())
    <div class="panel">Create an active category before adding a bike model. <a class="secondary-link" href="{{ route('admin.categories.create') }}">Add category</a></div>
@endif

<form method="POST" enctype="multipart/form-data" action="{{ isset($bikeModel) ? route('admin.bike-models.update', $bikeModel) : route('admin.bike-models.store') }}">
    @csrf
    @isset($bikeModel)
        @method('PUT')
    @endisset
    <div class="form-grid">
        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $bikeModel->category_id ?? '') === (string) $category->id)>{{ $category->name }}{{ $category->status === 'inactive' ? ' (inactive)' : '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="brand">Brand</label>
            <input id="brand" name="brand" value="{{ old('brand', $bikeModel->brand ?? '') }}" maxlength="100" required>
        </div>
        <div class="field">
            <label for="name">Model name</label>
            <input id="name" name="name" value="{{ old('name', $bikeModel->name ?? '') }}" maxlength="150" required>
        </div>
        <div class="field span-2">
            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="5000">{{ old('description', $bikeModel->description ?? '') }}</textarea>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="active" @selected(old('status', $bikeModel->status ?? 'active') === 'active')>Active</option>
                <option value="inactive" @selected(old('status', $bikeModel->status ?? '') === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="field">
            <label for="image">Main image (JPG, PNG or WebP, max 2 MB)</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </div>
        @isset($bikeModel)
            @if ($bikeModel->image_path)
                <div class="field span-2">
                    <p><strong>Current image</strong></p>
                    <img src="{{ asset('storage/'.$bikeModel->image_path) }}" alt="{{ $bikeModel->brand }} {{ $bikeModel->name }}" style="max-width:260px;max-height:180px;object-fit:cover;border-radius:12px">
                    <label><input type="checkbox" name="remove_image" value="1" style="width:auto"> Remove current image</label>
                </div>
            @endif
        @endisset
    </div>
    <p class="muted-text">Rental rates are global across bike models. Images are stored locally; the customer catalog hides inactive models and categories.</p>
    <div class="form-actions">
        <button class="action-link" type="submit" @disabled($categories->isEmpty())>{{ isset($bikeModel) ? 'Save changes' : 'Create bike model' }}</button>
        <a class="secondary-link" href="{{ route('admin.bike-models.index') }}">Cancel</a>
    </div>
</form>
