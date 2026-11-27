<?php

namespace App\Http\Controllers;

use App\Models\BikeCategory;
use App\Models\BikeModel;
use App\Models\RentalRate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BikeCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => [
                'nullable',
                'string',
                Rule::exists('bike_categories', 'slug')->where('status', 'active'),
            ],
        ]);

        $bikeModels = BikeModel::query()
            ->activeCatalog()
            ->with('category')
            ->withCount(['units as operational_units_count' => fn ($query) => $query->operational()])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query
                ->where(fn ($query) => $query
                    ->where('brand', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")))
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query
                ->whereHas('category', fn ($category) => $category->where('slug', $slug)))
            ->orderBy('brand')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = BikeCategory::active()->orderBy('name')->get();
        $rentalRates = RentalRate::orderBy('id')->get();

        return view('bikes.index', compact('bikeModels', 'categories', 'filters', 'rentalRates'));
    }

    public function show(string $bikeModel): View
    {
        $bikeModel = BikeModel::query()
            ->activeCatalog()
            ->with('category')
            ->withCount(['units as operational_units_count' => fn ($query) => $query->operational()])
            ->where(function ($query) use ($bikeModel) {
                $query->where('slug', $bikeModel);
                if (is_numeric($bikeModel)) {
                    $query->orWhere('id', (int) $bikeModel);
                }
            })
            ->firstOrFail();
        $rentalRates = RentalRate::orderBy('id')->get();

        return view('bikes.show', compact('bikeModel', 'rentalRates'));
    }
}
