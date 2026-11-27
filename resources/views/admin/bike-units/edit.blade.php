@extends('layouts.gowes')

@section('title', 'Edit Bike Unit - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Edit bike unit</h1><p class="subtitle">Update its model assignment, condition, or operational status.</p></div></div>
    @include('admin.bike-units._form', ['bikeUnit' => $bikeUnit])
</div>
@endsection
