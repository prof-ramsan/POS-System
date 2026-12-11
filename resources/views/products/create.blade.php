@extends('layouts.app')

@section('title', 'Add Product | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add New Product</h2>
    <p class="text-muted">Enter the product details below.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Product Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Category *</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">SKU *</label>
                    <input type="text" name="sku" class="form-control"
                           value="{{ old('sku') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Barcode</label>
                    <input type="text" name="barcode" class="form-control"
                           value="{{ old('barcode') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Cost Price *</label>
                    <input type="number" name="cost_price" class="form-control"
                           value="{{ old('cost_price') }}"
                           min="0" step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Selling Price *</label>
                    <input type="number" name="selling_price" class="form-control"
                           value="{{ old('selling_price') }}"
                           min="0" step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Minimum Stock *</label>
                    <input type="number" name="minimum_stock" class="form-control"
                           value="{{ old('minimum_stock', 5) }}"
                           min="0" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control"
                              rows="3">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="alert alert-info">
                Initial stock is set to zero. Stock will be updated through purchases and inventory transactions.
            </div>

            <button type="submit" class="btn btn-primary">
                Save Product
            </button>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection
