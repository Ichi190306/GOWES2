@extends('layouts.gowes')

@section('title', 'Tinjau Pemesanan '.$booking->public_reference.' - GOWES Admin')

@section('content')
<div class="wide-card" style="border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    @php
        $bookingLabels = [
            'pending_payment' => 'Menunggu Pembayaran',
            'confirmed' => 'Dikonfirmasi',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
            'fulfilled' => 'Selesai'
        ];
        $bookingBadgeStyles = [
            'pending_payment' => 'background: #fef3c7; color: #92400e; border: 1px solid #fde68a;',
            'confirmed' => 'background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;',
            'fulfilled' => 'background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;',
            'cancelled' => 'background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;',
            'expired' => 'background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb;',
        ];

        $paymentLabels = [
            'unpaid' => 'Belum Dibayar',
            'submitted' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'expired' => 'Kedaluwarsa'
        ];
        $paymentBadgeStyles = [
            'unpaid' => 'background: #fef3c7; color: #92400e;',
            'submitted' => 'background: #e0f2fe; color: #075985; border: 1px solid #bae6fd;',
            'verified' => 'background: #dcfce7; color: #166534;',
            'rejected' => 'background: #fee2e2; color: #991b1b;',
            'expired' => 'background: #f3f4f6; color: #374151;',
        ];
    @endphp

    {{-- Breadcrumb Navigation --}}
    <div style="margin-bottom: 20px;">
        <a class="secondary-link" href="{{ route('admin.bookings.index') }}" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 700;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Kembali ke Manajemen Pemesanan
        </a>
    </div>

    {{-- Header Section --}}
    <div class="page-heading" style="border-bottom: 1px solid var(--line); padding-bottom: 24px; margin-bottom: 24px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px; flex-wrap: wrap;">
                <span class="badge" style="{{ $bookingBadgeStyles[$booking->status] ?? '' }} padding: 5px 12px; font-size: 12px;">
                    ● {{ $bookingLabels[$booking->status] ?? $booking->status }}
                </span>
                <span class="badge" style="{{ $paymentBadgeStyles[$booking->payment->status] ?? '' }} padding: 5px 12px; font-size: 12px;">
                    💳 {{ $paymentLabels[$booking->payment->status] ?? $booking->payment->status }}
                </span>
            </div>
            <h1 style="font-size: 26px; font-weight: 900; letter-spacing: -0.8px; margin: 0 0 4px;">
                {{ $booking->public_reference }}
            </h1>
            <p class="subtitle" style="margin: 0;">Dibuat pada {{ $booking->created_at->setTimezone(config('gowes.booking_timezone'))->format('d M Y, H:i') }} WIB</p>
        </div>
        <div style="text-align: right;">
            <span style="font-size: 12px; font-weight: 700; color: var(--muted); text-transform: uppercase;">Total Tagihan</span>
            <div style="font-size: 28px; font-weight: 900; color: var(--ink);">
                Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success" role="status" style="border-radius: 12px; padding: 14px 18px; margin-bottom: 20px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('warning'))
        <div class="error" role="status" style="border-radius: 12px; padding: 14px 18px; margin-bottom: 20px;">
            {{ session('warning') }}
        </div>
    @endif
    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li class="error" style="border-radius: 10px;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Main Info Grid (2 Columns) --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">
        {{-- Card Customer & Armada --}}
        <div class="panel" style="margin: 0; border-radius: 16px; border: 1px solid var(--line);">
            <h2 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <span style="background: #f3f4f6; width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;">👤</span>
                Informasi Pelanggan & Sepeda
            </h2>
            <div style="display: grid; gap: 12px; font-size: 14px;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Nama Pelanggan</span>
                    <strong style="color: var(--ink);">{{ $booking->customer->name }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Email</span>
                    <strong style="color: var(--ink);">{{ $booking->customer->email }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Sepeda</span>
                    <strong style="color: var(--ink);">{{ $booking->bike_brand_snapshot }} {{ $booking->bike_model_snapshot }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Kategori</span>
                    <span class="badge">{{ $booking->bike_category_snapshot }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--muted);">Kode Inventaris Unit</span>
                    <code style="background: #f3f4f6; padding: 2px 8px; border-radius: 6px; font-weight: 700;">{{ $booking->bikeUnit->inventory_code }}</code>
                </div>
            </div>
        </div>

        {{-- Card Jadwal & Tarif --}}
        <div class="panel" style="margin: 0; border-radius: 16px; border: 1px solid var(--line);">
            <h2 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <span style="background: #ecfccb; width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;">⏱️</span>
                Jadwal & Rincian Sewa
            </h2>
            <div style="display: grid; gap: 12px; font-size: 14px;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Waktu Pengambilan</span>
                    <strong>{{ $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }} WIB</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Waktu Pengembalian</span>
                    <strong>{{ $booking->due_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i') }} WIB</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Durasi Sewa</span>
                    <strong style="color: #166534; background: #dcfce7; padding: 2px 8px; border-radius: 6px;">{{ $booking->duration_hours }} Jam</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--line-2); padding-bottom: 8px;">
                    <span style="color: var(--muted);">Batas Pembayaran</span>
                    <strong style="color: #92400e;">{{ $booking->payment_expires_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') }} WIB</strong>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: var(--muted);">Skema Tarif</span>
                    <span style="font-size: 13px; font-weight: 600;">
                        {{ $booking->rate_snapshot['applied_rule'] ?? 'Tarif standar' }}
                    </span>
                </div>
            </div>

            {{-- Audit Technical JSON Details (Collapsible) --}}
            <details style="margin-top: 14px; padding-top: 10px; border-top: 1px dashed var(--line); font-size: 12px;">
                <summary style="cursor: pointer; color: var(--muted); font-weight: 600;">Lihat data teknis tarif (JSON)</summary>
                <pre style="margin-top: 8px; padding: 12px; background: #f9fafb; border: 1px solid var(--line); border-radius: 8px; overflow-x: auto; font-size: 11px; line-height: 1.5;">{{ json_encode($booking->rate_snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </details>
        </div>
    </div>

    {{-- Section Peninjauan & Aksi Pembayaran --}}
    <section class="panel" style="border-radius: 16px; border: 1px solid var(--line); padding: 24px; margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
            <h2 style="font-size: 18px; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 8px;">
                <span>💳</span> Peninjauan Bukti Pembayaran
            </h2>
            <div>
                @if ($booking->payment->proof_path)
                    <a class="action-link" href="{{ route('admin.payments.proof', $booking->payment) }}" style="border-radius: 10px; font-size: 13px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Unduh Bukti Pembayaran Terbaru
                    </a>
                @else
                    <span class="muted-text" style="font-size: 13px;">Belum ada bukti pembayaran yang diunggah.</span>
                @endif
            </div>
        </div>

        {{-- Verification / Rejection Forms (Only when status is SUBMITTED) --}}
        @if ($booking->status === \App\Models\Booking::STATUS_PENDING_PAYMENT
            && $booking->payment->status === \App\Models\Payment::STATUS_SUBMITTED
            && $booking->payment->submitted_at
            && $booking->payment->submitted_at->lessThanOrEqualTo($booking->payment_expires_at))
            
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px; padding: 20px; margin-top: 16px;">
                <h3 style="color: #166534; margin: 0 0 8px; font-size: 15px;">Tindakan Verifikasi Admin</h3>
                <p class="muted-text" style="margin-bottom: 16px;">Pastikan nominal transfer sesuai dengan total tagihan sebelum memverifikasi.</p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                    {{-- Form Verifikasi --}}
                    <form method="POST" action="{{ route('admin.bookings.verify-payment', $booking) }}" style="background: #fff; padding: 18px; border-radius: 12px; border: 1px solid #bbf7d0;">
                        @csrf
                        <label for="verify-reason" style="font-weight: 700; color: #166534;">Catatan Verifikasi (Diterima)</label>
                        <textarea id="verify-reason" name="reason" minlength="5" maxlength="1000" placeholder="cth: Pembayaran via QRIS telah masuk dan sesuai nominal." required style="min-height: 80px; margin-bottom: 12px;"></textarea>
                        <button class="action-link" type="submit" style="width: 100%; justify-content: center; border-radius: 10px;">
                            ✓ Verifikasi & Konfirmasi Booking
                        </button>
                    </form>

                    {{-- Form Penolakan --}}
                    <form method="POST" action="{{ route('admin.bookings.reject-payment', $booking) }}" style="background: #fff; padding: 18px; border-radius: 12px; border: 1px solid #fecaca;">
                        @csrf
                        <label for="reject-reason" style="font-weight: 700; color: #991b1b;">Alasan Penolakan</label>
                        <textarea id="reject-reason" name="reason" minlength="5" maxlength="1000" placeholder="cth: Bukti transfer buram / nominal tidak sesuai." required style="min-height: 80px; margin-bottom: 12px;"></textarea>
                        <button type="submit" style="width: 100%; border: none; background: #fee2e2; color: #991b1b; padding: 10px; font-weight: 700; border-radius: 10px; cursor: pointer;">
                            ✕ Tolak Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Form Fulfil / Selesaikan Booking (Saat Status CONFIRMED) --}}
        @if ($booking->status === \App\Models\Booking::STATUS_CONFIRMED)
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 14px; padding: 20px; margin-top: 16px;">
                <h3 style="color: #1e40af; margin: 0 0 6px; font-size: 16px;">Selesaikan Pemesanan (Pengembalian Sepeda)</h3>
                <p class="muted-text" style="margin-bottom: 14px;">Gunakan formulir ini setelah pelanggan selesai menggunakan sepeda dan mengembalikannya ke tempat sewa.</p>
                <form method="POST" action="{{ route('admin.bookings.fulfill', $booking) }}" onsubmit="return confirm('Tandai pemesanan ini sebagai selesai? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    <label for="fulfill-reason" style="font-weight: 700;">Catatan Pengembalian</label>
                    <textarea id="fulfill-reason" name="reason" minlength="5" maxlength="1000" required placeholder="cth: Sepeda dikembalikan tepat waktu dalam kondisi bersih dan baik." style="min-height: 80px; margin-bottom: 14px;"></textarea>
                    <button class="action-link" type="submit" style="border-radius: 10px; font-weight: 800; padding: 11px 22px;">
                        ✓ Tandai Pemesanan Selesai
                    </button>
                </form>
            </div>
        @endif

        {{-- Form Pembatalan Administratif --}}
        @if (in_array($booking->status, [\App\Models\Booking::STATUS_PENDING_PAYMENT, \App\Models\Booking::STATUS_CONFIRMED], true))
            <div style="margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--line);">
                <details>
                    <summary style="cursor: pointer; color: #b91c1c; font-weight: 700; font-size: 14px;">Batalkan Pemesanan Ini (Aksi Khusus Admin)</summary>
                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" style="margin-top: 12px; background: #fef2f2; border: 1px solid #fecaca; padding: 18px; border-radius: 12px;" onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini secara administratif?')">
                        @csrf
                        <label for="cancel-reason" style="color: #991b1b; font-weight: 700;">Alasan Pembatalan oleh Admin</label>
                        <textarea id="cancel-reason" name="reason" minlength="5" maxlength="1000" required placeholder="cth: Permintaan khusus pembatalan oleh customer." style="min-height: 70px; margin-bottom: 12px;"></textarea>
                        <button type="submit" style="background: #dc2626; color: #fff; border: none; padding: 9px 18px; font-weight: 700; border-radius: 8px; cursor: pointer;">
                            Batalkan Pemesanan
                        </button>
                    </form>
                </details>
            </div>
        @endif
    </section>

    {{-- Section Riwayat & Audit Trail --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
        {{-- Riwayat Pemesanan --}}
        <section class="panel" style="margin: 0; border-radius: 16px; border: 1px solid var(--line);">
            <h2 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <span>📋</span> Riwayat Status Pemesanan
            </h2>
            <ol style="list-style: none; padding: 0; margin: 0; display: grid; gap: 14px;">
                @foreach ($booking->statusHistories as $history)
                    <li style="position: relative; padding-left: 20px; border-left: 2px solid var(--line); font-size: 13px;">
                        <span style="position: absolute; left: -6px; top: 3px; width: 10px; height: 10px; border-radius: 50%; background: var(--ink);"></span>
                        <div style="font-weight: 800; color: var(--ink);">{{ $bookingLabels[$history->to_status] ?? $history->to_status }}</div>
                        <div style="color: var(--muted); font-size: 12px; margin-top: 2px;">
                            {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') }} WIB · <strong style="color: var(--ink);">{{ $history->actor?->name ?? 'Sistem' }}</strong>
                        </div>
                        @if ($history->reason)
                            <div style="background: #f9fafb; border: 1px solid var(--line-2); border-radius: 6px; padding: 6px 10px; margin-top: 6px; color: #374151;">
                                {{ $history->reason }}
                            </div>
                        @endif
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Riwayat Pembayaran --}}
        <section class="panel" style="margin: 0; border-radius: 16px; border: 1px solid var(--line);">
            <h2 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <span>💳</span> Riwayat Status Pembayaran
            </h2>
            <ol style="list-style: none; padding: 0; margin: 0; display: grid; gap: 14px;">
                @foreach ($booking->payment->statusHistories as $history)
                    <li style="position: relative; padding-left: 20px; border-left: 2px solid var(--line); font-size: 13px;">
                        <span style="position: absolute; left: -6px; top: 3px; width: 10px; height: 10px; border-radius: 50%; background: var(--lime);"></span>
                        <div style="font-weight: 800; color: var(--ink);">{{ $paymentLabels[$history->to_status] ?? $history->to_status }}</div>
                        <div style="color: var(--muted); font-size: 12px; margin-top: 2px;">
                            {{ $history->created_at->setTimezone(config('gowes.booking_timezone'))->format('d/m/Y, H:i:s') }} WIB · <strong style="color: var(--ink);">{{ $history->actor?->name ?? 'Sistem' }}</strong>
                        </div>
                        @if ($history->reason)
                            <div style="background: #f9fafb; border: 1px solid var(--line-2); border-radius: 6px; padding: 6px 10px; margin-top: 6px; color: #374151;">
                                {{ $history->reason }}
                            </div>
                        @endif
                        @if ($history->proof_path_snapshot)
                            <div style="margin-top: 6px;">
                                <a class="secondary-link" href="{{ route('admin.payment-history.proof', $history) }}" style="font-size: 12px; font-weight: 700;">
                                    📎 Unduh Bukti Versi Ini
                                </a>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
</div>
@endsection
