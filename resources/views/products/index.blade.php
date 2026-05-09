@extends('layouts.main')
@section('content') 
  {{-- <!-- Botón para crear nuevo producto -->
  <a href="{{ route('create_product') }}" class="mt-md-5 btn btn-outline-success mb-3">Add Product</a> --}}

  <table class="table mt-md-5">
    <th>
      <tr>
        <th scope="col">Name</th>
        <th scope="col">Price</th>
        <th scope="col">Description</th>
        <th scope="col">Actions</th>
      </tr>
    </th>
    <tb>
      @forelse ($products as $product)
        <tr>
          <th scope="row">{{ $product->name }}</th>
          <td>{{ $product->price }}</td>
          <td>{{ $product->description }}</td>
          <td>
            <!-- Botón Update -->
            <button 
              type="button" 
              class="btn btn-outline-primary" 
              data-bs-toggle="modal" 
              data-bs-target="#modal{{ $product->id }}"
            >
              Update
            </button>
            @include('products.update')

            <!-- Botón Delete -->
            <form method="POST" action="{{ route('destroy_product', $product) }}" style="display:inline;"">
              @csrf
              @method('DELETE')
              <button 
                type="submit" 
                class="btn btn-outline-danger" 
                onclick="return confirm('Are you sure you want to remove this product??')"
              >
                Delete
              </button>
            </form>
            
          </td>
        </tr>
      @empty
        <tr>
            <td colspan="4" class="text-center">No products found</td>
        </tr>
      @endforelse 
    </tb>
  </table>
  @if (session('success'))
    <div class="alert alert-success" role="alert">
      {{ session('success') }}
    </div>
  @endif
@endsection