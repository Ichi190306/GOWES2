@extends('layouts.gowes')

@section('title', 'Add Category - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Add category</h1><p class="subtitle">Create a new bike category.</p></div></div>
    @include('admin.categories._form')
</div>
@endsection
