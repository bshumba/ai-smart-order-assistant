@extends('layouts.app')

@section('title', 'Add Product')

@section('breadcrumbs')
    <x-breadcrumbs current="Add Product" parent="Products" :href="route('products.index')" />
@endsection

@section('content')
    <x-page-header title="Add Product" description="Add a catalogue item for future quotations." />
    @include('products.form', ['action' => route('products.store'), 'product' => null])
@endsection
