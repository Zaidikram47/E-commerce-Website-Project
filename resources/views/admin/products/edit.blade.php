@extends('layouts.admin')
@section('title', 'Edit · '.$product->name)
@section('page-title', 'Edit product')

@section('content')
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @include('admin.products._form')
</form>
@endsection
