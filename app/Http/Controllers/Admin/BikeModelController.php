<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBikeModelRequest;
use App\Http\Requests\Admin\UpdateBikeModelRequest;
use App\Models\BikeCategory;
use App\Models\BikeModel;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class BikeModelController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
            'category' => ['nullable', 'integer', 'exists:bike_categories,id'],
        ]);

        $bikeModels = BikeModel::query()
            ->with('category')
            ->withCount('units')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query
                ->where(fn ($query) => $query
                    ->where('brand', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = BikeCategory::orderBy('name')->get();

        return view('admin.bike-models.index', compact('bikeModels', 'categories'));
    }

    public function create(): View
    {
        $categories = BikeCategory::active()->orderBy('name')->get();

        return view('admin.bike-models.create', compact('categories'));
    }

    public function store(StoreBikeModelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);
        $data['slug'] = UniqueSlug::generate($data['brand'].'-'.$data['name'], new BikeModel, maxLength: 180);

        $newImagePath = $image?->store('bike-models', 'public');
        if ($image && ! is_string($newImagePath)) {
            throw new RuntimeException('Bike model image could not be stored.');
        }

        if ($newImagePath) {
            $data['image_path'] = $newImagePath;
        }

        $saved = false;

        try {
            DB::transaction(fn () => BikeModel::create($data));
            $saved = true;
        } finally {
            if (! $saved && $newImagePath) {
                $this->deleteStoredImage($newImagePath);
            }
        }

        return redirect()->route('admin.bike-models.index')->with('success', 'Model sepeda berhasil dibuat.');
    }

    public function edit(BikeModel $bikeModel): View
    {
        $categories = BikeCategory::active()->orderBy('name')->get();
        if ($bikeModel->category->status === 'inactive') {
            $categories->push($bikeModel->category);
            $categories = $categories->unique('id')->sortBy('name');
        }

        return view('admin.bike-models.edit', compact('bikeModel', 'categories'));
    }

    public function update(UpdateBikeModelRequest $request, BikeModel $bikeModel): RedirectResponse
    {
        $data = $request->validated();
        $image = $request->file('image');
        $removeImage = (bool) ($data['remove_image'] ?? false);
        unset($data['image'], $data['remove_image']);

        if ($data['brand'] !== $bikeModel->brand || $data['name'] !== $bikeModel->name) {
            $data['slug'] = UniqueSlug::generate(
                $data['brand'].'-'.$data['name'],
                $bikeModel,
                $bikeModel->id,
                180
            );
        }

        $oldImagePath = $bikeModel->image_path;
        $newImagePath = $image?->store('bike-models', 'public');
        if ($image && ! is_string($newImagePath)) {
            throw new RuntimeException('Bike model image could not be stored.');
        }

        $targetImagePath = $newImagePath ?: ($removeImage ? null : $oldImagePath);
        $data['image_path'] = $targetImagePath;
        $saved = false;

        try {
            DB::transaction(fn () => $bikeModel->update($data));
            $saved = true;
        } finally {
            if (! $saved && $newImagePath) {
                $this->deleteStoredImage($newImagePath);
            }
        }

        if ($oldImagePath && $oldImagePath !== $targetImagePath) {
            $this->deleteStoredImage($oldImagePath);
        }

        return redirect()->route('admin.bike-models.index')->with('success', 'Model sepeda berhasil diperbarui.');
    }

    private function deleteStoredImage(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            Log::warning('Unable to remove a bike model image.', ['path' => $path]);
        }
    }
}
