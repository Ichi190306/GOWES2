@extends('layouts.gowes')

@section('title', 'Dashboard Customer - GOWES')

@section('content')
<div class="wide-card">
    <h1>Halo, {{ auth()->user()->name }}.</h1>
    <p class="subtitle">Dashboard Customer GOWES.</p>
    <p><a class="action-link" href="{{ route('bookings.index') }}">View my bookings</a></p>
    <p><a class="secondary-link" href="{{ route('bikes.index') }}">Explore bikes</a></p>
</div>
@endsection
