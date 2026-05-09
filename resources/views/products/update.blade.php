<!-- Modal -->
<div class="modal fade " id="modal{{ $product->id }}" tabindex="-1" aria-labelledby="modal{{ $product->id }}Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modal{{ $product->id }}Label">Update Product</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form method="POST" action="{{ route('update_product', $product) }}">
          @csrf
          @method('PUT')
          <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ $product->name }}" class="form-control" required>
          </div>
          <div>
            <label for="price">Price:</label>
            <input type="text" id="price" name="price" value="{{ $product->price }}"  class="form-control" required>
          </div>
          <div>
            <label for="description">Description:</label>
            <input type="text" id="description" value="{{ $product->description }}"  name="description" class="form-control" required>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-outline-primary">Save changes</button>
          </div>
        </form>
      </div>
      
    </div>
  </div>
</div>