@extends('layouts.gowes')

@section('title', 'Tambah Model Sepeda - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Tambah model sepeda</h1><p class="subtitle">Tambahkan model katalog, lalu daftarkan unit fisiknya.</p></div></div>
    @include('admin.bike-models._form')
</div>
@endsection
