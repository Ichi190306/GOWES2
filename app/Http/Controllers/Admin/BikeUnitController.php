<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBikeUnitRequest;
use App\Http\Requests\Admin\UpdateBikeUnitRequest;
use App\Models\BikeModel;
use App\Models\BikeUnit;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BikeUnitController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:available,maintenance,inactive'],
            'condition' => ['nullable', 'in:good,fair,poor'],
        ]);

        $bikeUnits = BikeUnit::query()
            ->with('bikeModel.category')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query
                ->where(fn ($query) => $query
                    ->where('inventory_code', 'like', "%{$search}%")
                    ->orWhereHas('bikeModel', fn ($query) => $query
                        ->where('brand', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%"))))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['condition'] ?? null, fn ($query, $condition) => $query->where('physical_condition', $condition))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bike-units.index', compact('bikeUnits'));
    }

    public function create(): View
    {
        $bikeModels = BikeModel::with('category')->orderBy('brand')->orderBy('name')->get();

        return view('admin.bike-units.create', compact('bikeModels'));
    }

    public function store(StoreBikeUnitRequest $request): RedirectResponse
    {
        BikeUnit::create($request->validated());

        return redirect()->route('admin.bike-units.index')->with('success', 'Unit sepeda berhasil ditambahkan.');
    }

    public function edit(BikeUnit $bikeUnit): View
    {
        $bikeUnit->load('bikeModel.category');
        $bikeModels = BikeModel::with('category')->orderBy('brand')->orderBy('name')->get();

        return view('admin.bike-units.edit', compact('bikeUnit', 'bikeModels'));
    }

    public function update(UpdateBikeUnitRequest $request, BikeUnit $bikeUnit): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($bikeUnit, $data) {
            $unit = BikeUnit::query()->lockForUpdate()->findOrFail($bikeUnit->id);
            $affectsAvailability = $data['status'] !== 'available'
                || (int) $data['bike_model_id'] !== $unit->bike_model_id;

            if ($affectsAvailability && Booking::query()
                ->where('bike_unit_id', $unit->id)
                ->where('due_at', '>', now())
                ->where(function ($query) {
                    $query->where('status', Booking::STATUS_CONFIRMED)
                        ->orWhere(function ($pending) {
                            $pending->where('status', Booking::STATUS_PENDING_PAYMENT)
                                ->where(function ($hold) {
                                    $hold->where('payment_expires_at', '>', now())
                                        ->orWhereHas('payment', fn ($payment) => $payment
                                            ->where('status', Payment::STATUS_SUBMITTED)
                                            ->whereNotNull('proof_path')
                                            ->whereNotNull('submitted_at')
                                            ->whereColumn('payments.submitted_at', '<=', 'bookings.payment_expires_at'));
                                });
                        });
                })
                ->lockForUpdate()
                ->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Unit ini memiliki pemesanan aktif atau mendatang sehingga tidak dapat dinonaktifkan atau dialihkan.',
                ]);
            }

            $unit->update($data);
        }, attempts: 3);

        return redirect()->route('admin.bike-units.index')->with('success', 'Unit sepeda berhasil diperbarui.');
    }
}
