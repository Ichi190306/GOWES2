@if ($errors->any())
    <ul class="errors">
        @foreach ($errors->all() as $error)
            <li class="error">{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf
    @isset($category)
        @method('PUT')
    @endisset
    <div class="form-grid">
        <div class="field span-2">
            <label for="name">Category name</label>
            <input id="name" name="name" value="{{ old('name', $category->name ?? '') }}" maxlength="100" required>
        </div>
        <div class="field span-2">
            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="2000">{{ old('description', $category->description ?? '') }}</textarea>
        </div>
        @isset($category)
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $category->status) === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option>
                </select>
            </div>
        @endisset
    </div>
    <div class="form-actions">
        <button class="action-link" type="submit">{{ isset($category) ? 'Save changes' : 'Create category' }}</button>
        <a class="secondary-link" href="{{ route('admin.categories.index') }}">Cancel</a>
    </div>
</form>
