@extends('layouts.gowes')

@section('title', 'Unit Sepeda - GOWES Admin')

@section('content')
<div class="wide-card" style="border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="page-heading">
        <div>
            <span class="badge" style="margin-bottom: 8px;">Inventaris Armada Fisik</span>
            <h1 style="font-size: 26px; font-weight: 800; letter-spacing: -0.8px;">Unit Sepeda</h1>
            <p class="subtitle" style="margin-bottom: 0;">Kelola nomor fisik/inventaris unit sepeda. Foto sepeda dikelola pada menu <strong><a class="secondary-link" href="{{ route('admin.bike-models.index') }}">Model Sepeda</a></strong>.</p>
        </div>
        <a class="action-link" href="{{ route('admin.bike-units.create') }}" style="border-radius: 10px; font-weight: 800;">+ Tambah Unit Sepeda</a>
    </div>

    @if (session('success'))
        <div class="alert-success" style="border-radius: 12px;">{{ session('success') }}</div>
    @endif

    {{-- Filter Form --}}
    <section class="panel" style="background: #fafafa; border-radius: 16px; padding: 18px;">
        <form class="filter-form" method="GET" action="{{ route('admin.bike-units.index') }}">
            <div class="field" style="flex: 2 1 200px;">
                <label for="q">Pencarian</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Kode inventaris, merek, atau nama model...">
            </div>
            <div class="field" style="flex: 1 1 180px;">
                <label for="status">Status Operasional</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    @foreach (['available', 'maintenance', 'inactive'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ ['available' => 'Tersedia', 'maintenance' => 'Dalam Perawatan', 'inactive' => 'Nonaktif'][$status] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="flex: 1 1 160px;">
                <label for="condition">Kondisi Fisik</label>
                <select id="condition" name="condition">
                    <option value="">Semua Kondisi</option>
                    @foreach (['good', 'fair', 'poor'] as $condition)
                        <option value="{{ $condition }}" @selected(request('condition') === $condition)>
                            {{ ['good' => 'Baik', 'fair' => 'Cukup', 'poor' => 'Buruk'][$condition] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <button class="action-link" type="submit" style="padding: 10px 18px; border-radius: 10px; font-weight: 800;">Terapkan</button>
                <a class="secondary-link" href="{{ route('admin.bike-units.index') }}" style="padding: 10px 14px; background: #fff; border: 1px solid var(--line); border-radius: 10px;">Reset</a>
            </div>
        </form>
    </section>

    @if ($bikeUnits->isEmpty())
        <div class="panel" style="text-align: center; padding: 48px 24px; border-radius: 16px;">
            <div style="font-size: 32px; margin-bottom: 8px;">🚲</div>
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Unit sepeda tidak ditemukan</h3>
            <p class="muted-text">Tambahkan unit fisik baru atau sesuaikan filter pencarian Anda.</p>
        </div>
    @else
        <div class="table-wrap" style="border-radius: 14px; overflow: hidden; border: 1px solid var(--line);">
            <table>
                <thead>
                    <tr>
                        <th>Foto & Model Sepeda</th>
                        <th>Kode Inventaris</th>
                        <th>Kategori</th>
                        <th>Kondisi Fisik</th>
                        <th>Status Unit</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bikeUnits as $bikeUnit)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    @if ($bikeUnit->bikeModel->image_path)
                                        <img src="{{ asset('storage/'.$bikeUnit->bikeModel->image_path) }}" alt="{{ $bikeUnit->bikeModel->name }}" style="width: 50px; height: 38px; object-fit: cover; border-radius: 6px; border: 1px solid var(--line);">
                                    @else
                                        <div style="width: 50px; height: 38px; background: #f3f4f6; border: 1px solid var(--line); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 16px;" title="Belum ada foto model">
                                            🚲
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $bikeUnit->bikeModel->brand }} {{ $bikeUnit->bikeModel->name }}</strong>
                                        <div>
                                            <a class="secondary-link" href="{{ route('admin.bike-models.edit', $bikeUnit->bikeModel) }}" style="font-size: 11px;">
                                                {{ $bikeUnit->bikeModel->image_path ? 'Ubah foto model' : '+ Upload foto model' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <code style="font-weight: 800; font-size: 13px; color: var(--ink);">{{ $bikeUnit->inventory_code }}</code>
                            </td>
                            <td>
                                <span class="badge muted">{{ $bikeUnit->bikeModel->category->name }}</span>
                            </td>
                            <td>
                                @php
                                    $condStyle = match($bikeUnit->physical_condition) {
                                        'good' => 'color: #166534; font-weight: 700;',
                                        'fair' => 'color: #854d0e; font-weight: 700;',
                                        default => 'color: #991b1b; font-weight: 700;',
                                    };
                                @endphp
                                <span style="{{ $condStyle }}">
                                    {{ ['good' => 'Baik', 'fair' => 'Cukup', 'poor' => 'Buruk'][$bikeUnit->physical_condition] }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $statusBadge = match($bikeUnit->status) {
                                        'available' => 'background: #dcfce7; color: #166534;',
                                        'maintenance' => 'background: #fef3c7; color: #92400e;',
                                        default => 'background: #f3f4f6; color: #374151;',
                                    };
                                @endphp
                                <span class="badge" style="{{ $statusBadge }}">
                                    {{ ['available' => 'Tersedia', 'maintenance' => 'Dalam Perawatan', 'inactive' => 'Nonaktif'][$bikeUnit->status] }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a class="action-link" href="{{ route('admin.bike-units.edit', $bikeUnit) }}" style="padding: 6px 14px; font-size: 12px; border-radius: 8px;">
                                    Ubah Unit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination" style="margin-top: 16px;">{{ $bikeUnits->links() }}</div>
    @endif
</div>
@endsection
