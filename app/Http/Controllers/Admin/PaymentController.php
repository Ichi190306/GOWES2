<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:all,unpaid,submitted,verified,rejected,expired'],
        ]);
        $filters['status'] ??= Payment::STATUS_SUBMITTED;

        $payments = Payment::query()
            ->with(['booking.customer'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query
                ->whereHas('booking', fn ($booking) => $booking
                    ->where('public_reference', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($customer) => $customer
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"))))
            ->when($filters['status'] !== 'all', fn ($query) => $query->where('status', $filters['status']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'filters'));
    }
}
