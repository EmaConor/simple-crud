@extends('layouts.main')
@section('content')
  <div class="card mt-md-5">
    <div class="card-body">

      <h5>Add Product</h5>

      <form method="POST" action="{{ route('store_product') }}">
        @csrf
        <div>
          <label for="name">Name:</label>
          <input 
            type="text" 
            id="name" 
            name="name" 
            class="form-control" 
            value="{{ old('name', $product->name ?? '') }}" 
            required
          >
          @error('name')
            <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>
        <div>
          <label for="price">Price:</label>
          <input 
            type="text" 
            id="price" 
            name="price" 
            class="form-control" 
            value="{{ old('price', $product->price ?? '') }}"
            required
          >
          @error('price')
            <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>
        <div>
          <label for="description">Description:</label>
          <input 
            type="text" 
            id="description" 
            name="description" 
            value="{{ old('description', $product->description ?? '') }}" 
            class="form-control" 
            required
          >
          @error('description')
            <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>
        <button type="submit" class="form-control">Save</button>
      </form>

      @if (session('success'))
        <div class="alert alert-success" role="alert">
          {{ session('success') }}
        </div>
      @endif

    </div>
  </div>
@endsection