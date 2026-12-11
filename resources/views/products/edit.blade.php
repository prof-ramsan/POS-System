@extends('layouts.app')

@section('title', 'Edit Product | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Product</h2>
    <p class="text-muted">Update product details and availability.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('products.update', $product) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Product Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Category *</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">SKU *</label>
                    <input type="text" name="sku" class="form-control"
                           value="{{ old('sku', $product->sku) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Barcode</label>
                    <input type="text" name="barcode" class="form-control"
                           value="{{ old('barcode', $product->barcode) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Cost Price *</label>
                    <input type="number" name="cost_price" class="form-control"
                           value="{{ old('cost_price', $product->cost_price) }}"
                           min="0" step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Selling Price *</label>
                    <input type="number" name="selling_price" class="form-control"
                           value="{{ old('selling_price', $product->selling_price) }}"
                           min="0" step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Minimum Stock *</label>
                    <input type="number" name="minimum_stock" class="form-control"
                           value="{{ old('minimum_stock', $product->minimum_stock) }}"
                           min="0" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Current Stock</label>
                    <input type="number" class="form-control"
                           value="{{ $product->stock_quantity }}" disabled>
                    <small class="text-muted">
                        Stock is managed through inventory transactions.
                    </small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="active"
                            @selected(old('status', $product->status) === 'active')>
                            Active
                        </option>
                        <option value="inactive"
                            @selected(old('status', $product->status) === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control"
                              rows="3">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Product
            </button>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection
