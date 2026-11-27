@extends('layouts.gowes')

@section('title', 'Jelajahi Sepeda - GOWES')

@section('content')
<div class="wide-card" style="border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="page-heading" style="margin-bottom: 28px;">
        <div>
            <span class="badge" style="margin-bottom: 8px;">Katalog Armada</span>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.8px;">Temukan sepeda untuk perjalanan Anda.</h1>
            <p class="subtitle" style="margin-bottom: 0;">Pilih sepeda terbaik yang siap menemani petualangan Anda hari ini.</p>
        </div>
    </div>

    {{-- Filter Search Panel --}}
    <section class="panel" style="background: #fafafa; border: 1px solid var(--line); border-radius: 16px; padding: 20px;">
        <form class="filter-form" method="GET" action="{{ route('bikes.index') }}">
            <div class="field" style="flex: 2 1 240px;">
                <label for="q">Pencarian Sepeda</label>
                <div style="position: relative;">
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari berdasarkan merek atau nama model...">
                </div>
            </div>
            <div class="field" style="flex: 1 1 180px;">
                <label for="category">Kategori</label>
                <select id="category" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <button class="action-link" type="submit" style="padding: 11px 20px; font-weight: 800; border-radius: 10px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Filter
                </button>
                @if (($filters['q'] ?? null) || ($filters['category'] ?? null))
                    <a class="secondary-link" href="{{ route('bikes.index') }}" style="padding: 10px 14px; background: #fff; border: 1px solid var(--line); border-radius: 10px;">Reset</a>
                @endif
            </div>
        </form>
    </section>

    {{-- Rate Highlights --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin: 24px 0 32px;">
        @foreach ($rentalRates as $rate)
            <div style="background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 14px 18px; display: flex; flex-direction: column; justify-content: center;">
                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted); letter-spacing: 0.05em;">
                    {{ ['four_hours' => '4 Jam Pertama', 'additional_hour' => 'Jam Tambahan', 'twenty_four_hours' => 'Maks. 24 Jam'][$rate->rate_key] ?? $rate->label }}
                </span>
                <span style="font-size: 20px; font-weight: 900; color: var(--ink); margin-top: 4px;">
                    Rp {{ number_format((int) $rate->amount, 0, ',', '.') }}
                </span>
            </div>
        @endforeach
    </div>

    {{-- Bike Cards Grid --}}
    @if ($bikeModels->isEmpty())
        <div class="panel" style="text-align: center; padding: 48px 24px; border-radius: 16px;">
            <div style="font-size: 36px; margin-bottom: 12px;">🚲</div>
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">Tidak ada sepeda yang cocok</h3>
            <p class="muted-text" style="max-width: 400px; margin: 0 auto 16px;">Coba gunakan kata kunci lain atau reset pilihan kategori Anda.</p>
            <a class="action-link" href="{{ route('bikes.index') }}" style="border-radius: 10px;">Lihat Semua Sepeda</a>
        </div>
    @else
        <div class="bike-grid">
            @foreach ($bikeModels as $bikeModel)
                <article class="bike-card" style="display: flex; flex-direction: column; border-radius: 16px; overflow: hidden; border: 1px solid var(--line); background: #fff;">
                    <div style="position: relative;">
                        @if ($bikeModel->image_path)
                            <img class="bike-photo" src="{{ asset('storage/'.$bikeModel->image_path) }}" alt="{{ $bikeModel->brand }} {{ $bikeModel->name }}" style="width:100%; height: 180px; object-fit:cover; padding:0;">
                        @else
                            <div class="bike-photo" role="img" aria-label="Foto belum tersedia untuk {{ $bikeModel->brand }} {{ $bikeModel->name }}" style="height: 180px;">
                                <div>
                                    <svg width="48" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 6px; display: block; opacity: 0.75;">
                                        <circle cx="5.5" cy="17.5" r="3.5"/>
                                        <circle cx="18.5" cy="17.5" r="3.5"/>
                                        <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5L9 9l4-3 3 5 4-1"/>
                                        <path d="M5.5 17.5 9 9"/>
                                    </svg>
                                    <span style="opacity: 0.85; font-size: 11px; font-weight: 700;">{{ strtoupper($bikeModel->category->name) }}</span>
                                </div>
                            </div>
                        @endif
                        <span class="badge" style="position: absolute; top: 12px; right: 12px; background: rgba(255,255,255,0.9); backdrop-filter: blur(4px); box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                            {{ $bikeModel->category->name }}
                        </span>
                    </div>
                    <div class="bike-card-body" style="padding: 18px; display: flex; flex-direction: column; flex: 1;">
                        <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--muted); letter-spacing: 0.04em;">{{ $bikeModel->brand }}</span>
                        <h2 style="font-size: 19px; font-weight: 800; margin: 4px 0 8px; line-height: 1.3;">{{ $bikeModel->name }}</h2>
                        
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--muted); margin-bottom: 18px;">
                            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #22c55e;"></span>
                            {{ $bikeModel->operational_units_count }} unit siap beroperasi
                        </div>

                        <div style="margin-top: auto; padding-top: 14px; border-top: 1px solid var(--line-2); display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-size: 13px; color: var(--muted);">Mulai Rp35rb</span>
                            <a class="action-link" href="{{ route('bikes.show', $bikeModel->slug) }}" style="padding: 8px 14px; font-size: 13px; border-radius: 8px;">
                                Detail & Pesan →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="pagination" style="margin-top: 24px;">{{ $bikeModels->links() }}</div>
    @endif

    <div style="margin-top: 24px; padding: 14px 18px; border-radius: 12px; background: #f9fafb; border: 1px solid var(--line); font-size: 13px; color: var(--muted);">
        💡 <strong>Catatan Armada:</strong> Ketersediaan unit diperiksa secara real-time pada rentang jam sewa yang Anda pilih saat checkout pemesanan.
    </div>
</div>
@endsection
