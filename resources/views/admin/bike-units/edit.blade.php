@extends('layouts.gowes')

@section('title', 'Ubah Unit Sepeda - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Ubah unit sepeda</h1><p class="subtitle">Perbarui model, kondisi, atau status operasional unit.</p></div></div>
    @include('admin.bike-units._form', ['bikeUnit' => $bikeUnit])
</div>
@endsection
