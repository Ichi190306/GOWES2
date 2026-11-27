@extends('layouts.gowes')

@section('title', 'Model Sepeda - GOWES Admin')

@section('content')
<div class="wide-card" style="border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="page-heading">
        <div>
            <span class="badge" style="margin-bottom: 8px;">Katalog Armada</span>
            <h1 style="font-size: 26px; font-weight: 800; letter-spacing: -0.8px;">Model Sepeda</h1>
            <p class="subtitle" style="margin-bottom: 0;">Upload foto sepeda dan kelola data spesifikasi model. Foto di sini akan tampil di katalog publik pelanggan.</p>
        </div>
        <a class="action-link" href="{{ route('admin.bike-models.create') }}" style="border-radius: 10px; font-weight: 800;">+ Tambah Model Sepeda</a>
    </div>

    @if (session('success'))
        <div class="alert-success" style="border-radius: 12px;">{{ session('success') }}</div>
    @endif

    {{-- Filter Form --}}
    <section class="panel" style="background: #fafafa; border-radius: 16px; padding: 18px;">
        <form class="filter-form" method="GET" action="{{ route('admin.bike-models.index') }}">
            <div class="field" style="flex: 2 1 200px;">
                <label for="q">Pencarian</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Merek atau nama model...">
            </div>
            <div class="field" style="flex: 1 1 180px;">
                <label for="category">Kategori</label>
                <select id="category" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }}{{ $category->status === 'inactive' ? ' (nonaktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="flex: 1 1 140px;">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div style="display: flex; gap: 8px; align-items: center;">
                <button class="action-link" type="submit" style="padding: 10px 18px; border-radius: 10px; font-weight: 800;">Terapkan</button>
                <a class="secondary-link" href="{{ route('admin.bike-models.index') }}" style="padding: 10px 14px; background: #fff; border: 1px solid var(--line); border-radius: 10px;">Reset</a>
            </div>
        </form>
    </section>

    @if ($bikeModels->isEmpty())
        <div class="panel" style="text-align: center; padding: 48px 24px; border-radius: 16px;">
            <div style="font-size: 32px; margin-bottom: 8px;">🚲</div>
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 4px;">Model sepeda tidak ditemukan</h3>
            <p class="muted-text">Tambahkan model sepeda baru ke dalam katalog.</p>
        </div>
    @else
        <div class="table-wrap" style="border-radius: 14px; overflow: hidden; border: 1px solid var(--line);">
            <table>
                <thead>
                    <tr>
                        <th>Foto & Model Sepeda</th>
                        <th>Kategori</th>
                        <th>Total Unit Fisik</th>
                        <th>Status Katalog</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bikeModels as $bikeModel)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 14px;">
                                    @if ($bikeModel->image_path)
                                        <img src="{{ asset('storage/'.$bikeModel->image_path) }}" alt="{{ $bikeModel->name }}" style="width: 60px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid var(--line);">
                                    @else
                                        <div style="width: 60px; height: 44px; background: #f3f4f6; border: 1px dashed var(--line); border-radius: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 16px;" title="Belum ada foto">
                                            <span>📷</span>
                                        </div>
                                    @endif
                                    <div>
                                        <strong style="font-size: 15px; color: var(--ink);">{{ $bikeModel->brand }} {{ $bikeModel->name }}</strong>
                                        <div style="font-size: 12px; color: var(--muted); margin-top: 2px;">
                                            {{ $bikeModel->image_path ? '✓ Foto terpasang' : 'Belum ada foto' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge">{{ $bikeModel->category->name }}</span>
                            </td>
                            <td>
                                <strong style="color: var(--ink);">{{ $bikeModel->units_count }}</strong> <span class="muted-text">unit terdaftar</span>
                            </td>
                            <td>
                                <span class="badge {{ $bikeModel->status === 'active' ? '' : 'muted' }}">
                                    {{ $bikeModel->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a class="action-link" href="{{ route('admin.bike-models.edit', $bikeModel) }}" style="padding: 6px 14px; font-size: 12px; border-radius: 8px;">
                                    Ubah / Upload Foto →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination" style="margin-top: 16px;">{{ $bikeModels->links() }}</div>
    @endif
</div>
@endsection
