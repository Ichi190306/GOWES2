@props(['notifications', 'pendingCount'])

@props(['notifications', 'pendingCount'])

<details class="admin-notification-menu" style="margin-bottom: 2px;">
    <summary class="admin-notification-toggle" aria-label="Notifikasi verifikasi pembayaran" style="cursor: pointer; user-select: none; display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; border-radius: 8px; transition: background 160ms;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <svg class="admin-notification-bell" viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;">
                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path>
            </svg>
            <span style="font-size: 14px; font-weight: 500;">Notifikasi</span>
        </div>
        <span class="admin-notification-badge" data-pending-payment-count="{{ $pendingCount }}" style="background: {{ $pendingCount > 0 ? 'var(--lime)' : 'rgba(255,255,255,0.2)' }}; color: var(--ink); font-weight: 900; font-size: 11px; padding: 2px 7px; border-radius: 999px;">
            {{ $pendingCount }}
        </span>
    </summary>

    {{-- Inline Accordion Panel (Bekerja sempurna di dalam sidebar tanpa terpotong overflow) --}}
    <div style="background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 12px; margin: 6px 0 10px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid rgba(255,255,255,0.08);">
            <span style="font-size: 12px; font-weight: 700; color: #fff;">Antrean Verifikasi ({{ $pendingCount }})</span>
            <a href="{{ route('admin.payments.index') }}" style="font-size: 11px; color: var(--lime); font-weight: 600; text-decoration: underline;">Buka Semua</a>
        </div>

        <div style="display: grid; gap: 8px; max-height: 280px; overflow-y: auto;">
            @forelse ($notifications as $notification)
                @php($data = $notification->data)
                @if (($data['event'] ?? null) === 'payment_proof_submitted')
                    <div style="background: rgba(255,255,255,0.06); border-radius: 8px; padding: 10px; font-size: 12px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <strong style="color: #fff;">{{ $data['customer_name'] ?? 'Pelanggan' }}</strong>
                            <span style="color: var(--lime); font-weight: 800;">Rp {{ number_format((float) ($data['amount'] ?? 0), 0, ',', '.') }}</span>
                        </div>
                        <div style="color: rgba(255,255,255,0.6); font-family: monospace; font-size: 11px; margin-bottom: 6px;">
                            {{ $data['booking_reference'] ?? '—' }}
                        </div>
                        @if (! empty($data['booking_id']))
                            <a href="{{ route('admin.bookings.show', (int) $data['booking_id']) }}" style="display: inline-block; background: var(--lime); color: var(--ink); padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 11px; text-decoration: none;">
                                Tinjau Bukti →
                            </a>
                        @endif
                    </div>
                @endif
            @empty
                <p style="margin: 0; padding: 8px 0; color: rgba(255,255,255,0.4); font-size: 12px; text-align: center;">
                    Tidak ada pembayaran menunggu verifikasi.
                </p>
            @endforelse
        </div>
    </div>
</details>
