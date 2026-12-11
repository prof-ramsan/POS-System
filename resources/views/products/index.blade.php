@extends('layouts.app')

@section('title', 'Products | POS System')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Products</h2>
        <p class="text-muted mb-0">Manage your products and stock information.</p>
    </div>

    @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Add Product
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Cost Price</th>
                        <th>Selling Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">
                                {{ $product->name }}
                            </td>

                            <td>{{ $product->sku }}</td>

                            <td>{{ $product->category->name }}</td>

                            <td>{{ number_format((float) $product->cost_price, 2) }}</td>

                            <td>{{ number_format((float) $product->selling_price, 2) }}</td>

                            <td>
                                <span class="badge {{ $product->stock_quantity <= $product->minimum_stock ? 'bg-warning text-dark' : 'bg-success' }}">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>

                            <td>
                                <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>

                            @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                                <td>
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    @if($product->status === 'active')
                                        <form method="POST"
                                              action="{{ route('products.destroy', $product) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Deactivate this product?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger">
                                                Deactivate
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links() }}

    </div>
</div>

@endsection
