@extends('layouts.gowes')

@section('title', 'Ubah Model Sepeda - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Ubah model sepeda</h1><p class="subtitle">Perbarui detail katalog dan status tampilnya.</p></div></div>
    @include('admin.bike-models._form', ['bikeModel' => $bikeModel])
</div>
@endsection
