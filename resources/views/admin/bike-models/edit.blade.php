@extends('layouts.gowes')

@section('title', 'Edit Bike Model - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Edit bike model</h1><p class="subtitle">Update its catalog details and visibility.</p></div></div>
    @include('admin.bike-models._form', ['bikeModel' => $bikeModel])
</div>
@endsection
