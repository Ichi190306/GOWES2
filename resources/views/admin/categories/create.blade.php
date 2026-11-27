@extends('layouts.gowes')

@section('title', 'Tambah Kategori - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Tambah kategori</h1><p class="subtitle">Buat kategori sepeda baru.</p></div></div>
    @include('admin.categories._form')
</div>
@endsection
