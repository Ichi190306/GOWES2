@extends('layouts.gowes')

@section('title', 'Edit Category - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Edit category</h1><p class="subtitle">Update details or change its visibility.</p></div></div>
    @include('admin.categories._form', ['category' => $category])
</div>
@endsection
