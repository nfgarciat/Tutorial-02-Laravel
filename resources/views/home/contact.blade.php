@extends('layouts.app')

@section('title', $title)
@section('subtitle', $subtitle)

@section('content')
<div class="row">
  <div class="col-md-6">
    <p><strong>Name:</strong> {{ $name }}</p>
    <p><strong>Address:</strong> {{ $address }}</p>
    <p><strong>Phone:</strong> {{ $phone }}</p>
  </div>
</div>
@endsection