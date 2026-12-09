@extends('layouts.app')

@section('title', 'Edit Product')

@section('breadcrumbs')
    <x-breadcrumbs current="Edit Product" parent="Products" :href="route('products.index')" />
@endsection

@section('content')
    <x-page-header title="Edit Product" description="Update the catalogue details for this product." />
    @include('products.form', ['action' => route('products.update', $product)])
@endsection
