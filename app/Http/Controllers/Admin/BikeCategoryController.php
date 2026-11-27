<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBikeCategoryRequest;
use App\Http\Requests\Admin\UpdateBikeCategoryRequest;
use App\Models\BikeCategory;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BikeCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $categories = BikeCategory::query()
            ->withCount('bikeModels')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query
                ->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreBikeCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = UniqueSlug::generate($data['name'], new BikeCategory, maxLength: 120);

        BikeCategory::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori sepeda berhasil dibuat.');
    }

    public function edit(BikeCategory $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateBikeCategoryRequest $request, BikeCategory $category): RedirectResponse
    {
        $data = $request->validated();

        if ($data['status'] === 'inactive' && $category->bikeModels()->where('status', 'active')->exists()) {
            throw ValidationException::withMessages([
                'status' => 'Nonaktifkan atau pindahkan model sepeda aktif sebelum menonaktifkan kategori ini.',
            ]);
        }

        if ($data['name'] !== $category->name) {
            $data['slug'] = UniqueSlug::generate($data['name'], $category, $category->id, 120);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori sepeda berhasil diperbarui.');
    }
}
