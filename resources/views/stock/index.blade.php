@extends('layouts.app')

@section('title', 'Stock In / Out')

@section('content')
    <h2 class="mb-4">Stock In / Out</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Product</th>
                <th>Current Qty</th>
                <th>Update Stock</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>
                        {{ $product->quantity }}
                        @if ($product->quantity <= 5)
                            <span class="badge bg-danger">Low</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <form method="POST" action="{{ route('products.stockIn', $product) }}" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="amount" class="form-control form-control-sm" style="width:90px" placeholder="Qty" min="1" required>
                                <button type="submit" class="btn btn-sm btn-success">Stock In</button>
                            </form>
                            <form method="POST" action="{{ route('products.stockOut', $product) }}" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="amount" class="form-control form-control-sm" style="width:90px" placeholder="Qty" min="1" max="{{ $product->quantity }}" required>
                                <button type="submit" class="btn btn-sm btn-warning">Stock Out</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">No products yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h5 class="mt-5">Recent movements</h5>
    <table class="table table-sm">
        <thead>
            <tr>
                <th>Date</th>
                <th>Product</th>
                <th>Type</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($movements as $movement)
                <tr>
                    <td>{{ $movement->created_at->format('d M Y, H:i') }}</td>
                    <td>{{ $movement->product->name ?? 'Deleted product' }}</td>
                    <td>
                        @if ($movement->type === 'in')
                            <span class="badge bg-success">Stock In</span>
                        @else
                            <span class="badge bg-warning text-dark">Stock Out</span>
                        @endif
                    </td>
                    <td>{{ $movement->quantity }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No movements yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection