@extends('layouts.gowes')

@section('title', 'Add Bike Unit - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Add bike unit</h1><p class="subtitle">Register one physical bicycle in the fleet.</p></div></div>
    @include('admin.bike-units._form')
</div>
@endsection
