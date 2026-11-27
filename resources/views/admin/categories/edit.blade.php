@extends('layouts.gowes')

@section('title', 'Ubah Kategori - GOWES Admin')

@section('content')
<div class="wide-card">
    <div class="page-heading"><div><h1>Ubah kategori</h1><p class="subtitle">Perbarui detail atau status tampil kategori.</p></div></div>
    @include('admin.categories._form', ['category' => $category])
</div>
@endsection
