@extends('layouts.gowes')

@section('title', 'Add Bike Model - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Add bike model</h1><p class="subtitle">Add a catalog model, then register its physical units.</p></div></div>
    @include('admin.bike-models._form')
</div>
@endsection
