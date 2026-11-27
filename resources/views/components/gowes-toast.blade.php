@props(['notification'])

@php
    $type = in_array($notification['type'] ?? null, ['success', 'info', 'warning', 'error'], true)
        ? $notification['type']
        : 'success';
@endphp

<div class="gowes-toast gowes-toast--{{ $type }}" data-gowes-toast data-duration="9000" role="{{ $type === 'error' ? 'alert' : 'status' }}" aria-live="{{ $type === 'error' ? 'assertive' : 'polite' }}">
    <span class="gowes-toast__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" focusable="false">
            @if ($type === 'success')
                <path d="m5 12.5 4.2 4.2L19 7"></path>
            @elseif ($type === 'error')
                <path d="M12 8v5m0 3h.01M10.3 3.9 1.8 18.6A1.6 1.6 0 0 0 3.2 21h17.6a1.6 1.6 0 0 0 1.4-2.4L13.7 3.9a2 2 0 0 0-3.4 0Z"></path>
            @else
                <path d="M12 16v-4m0-4h.01M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"></path>
            @endif
        </svg>
    </span>
    <div class="gowes-toast__content">
        <strong class="gowes-toast__title">{{ $notification['title'] ?? 'Notifikasi GOWES' }}</strong>
        <p>{{ $notification['message'] ?? '' }}</p>
    </div>
    <button class="gowes-toast__close" type="button" data-gowes-toast-dismiss aria-label="Tutup notifikasi">×</button>
</div>
