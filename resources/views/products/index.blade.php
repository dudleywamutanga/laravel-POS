@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <h2 class="mb-4">Products</h2>

    <div style="border: 1px grey dashed; padding: 12px;">
        <h5>Add new product</h5>
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-4 form-group">
                    <input class="form-control" type="text" name="name" placeholder="Product name" required>
                    <input class="form-control" type="number" step="0.01" name="price" placeholder="Price" required>
                    <input class="form-control" type="text" name="contact" placeholder="Supplier contact">
                </div>
                <div class="col-md-4 form-group">
                    <input class="form-control" type="text" name="category" placeholder="Category">
                    <input class="form-control" type="number" name="quantity" placeholder="Starting quantity" value="0" required>
                </div>
                <div class="col-md-4 form-group">
                    <textarea class="form-control" name="description" placeholder="Description" rows="3"></textarea>
                    <button class="form-control btn btn-secondary mt-2" type="submit">Add Product</button>
                </div>
            </div>
        </form>
        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>

    <br><h5>Products list</h5>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Options</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $i => $product)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>
                        {{ $product->quantity }}
                        @if ($product->quantity <= 5)
                            <span class="badge bg-danger">Low</span>
                        @endif
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#view-modal-{{ $product->id }}">View</button>
                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#stock-modal-{{ $product->id }}">Stock</button>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#edit-modal-{{ $product->id }}">Edit</button>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete this product?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>

                {{-- View modal --}}
                <div class="modal fade" id="view-modal-{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Category:</strong> {{ $product->category }}</p>
                                <p><strong>Price:</strong> {{ number_format($product->price, 2) }}</p>
                                <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
                                <p><strong>Contact:</strong> {{ $product->contact }}</p>
                                <p><strong>Description:</strong> {{ $product->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Stock in/out modal --}}
                <div class="modal fade" id="stock-modal-{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Update Stock — {{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Current quantity: <strong>{{ $product->quantity }}</strong></p>
                                <div class="d-flex gap-2">
                                    <form method="POST" action="{{ route('products.stockIn', $product) }}" class="d-flex gap-2">
                                        @csrf
                                        <input type="number" name="amount" class="form-control" placeholder="Amount" min="1" required>
                                        <button type="submit" class="btn btn-success">Stock In</button>
                                    </form>
                                    <form method="POST" action="{{ route('products.stockOut', $product) }}" class="d-flex gap-2">
                                        @csrf
                                        <input type="number" name="amount" class="form-control" placeholder="Amount" min="1" max="{{ $product->quantity }}" required>
                                        <button type="submit" class="btn btn-warning">Stock Out</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Edit modal --}}
                <div class="modal fade" id="edit-modal-{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit {{ $product->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('products.update', $product) }}">
                                @csrf @method('PUT')
                                <div class="modal-body row">
                                    <div class="col-md-6 form-group">
                                        <label>Name</label>
                                        <input class="form-control" type="text" name="name" value="{{ $product->name }}" required>
                                        <label class="mt-2">Category</label>
                                        <input class="form-control" type="text" name="category" value="{{ $product->category }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Price</label>
                                        <input class="form-control" type="number" step="0.01" name="price" value="{{ $product->price }}" required>
                                        <label class="mt-2">Quantity</label>
                                        <input class="form-control" type="number" name="quantity" value="{{ $product->quantity }}" required>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <label>Contact</label>
                                        <input class="form-control" type="text" name="contact" value="{{ $product->contact }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <tr><td colspan="6" class="text-center text-muted">No products yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection