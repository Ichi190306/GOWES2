@extends('layouts.gowes')

@section('title', 'Tambah Unit Sepeda - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Tambah unit sepeda</h1><p class="subtitle">Daftarkan satu sepeda fisik ke armada.</p></div></div>
    @include('admin.bike-units._form')
</div>
@endsection
