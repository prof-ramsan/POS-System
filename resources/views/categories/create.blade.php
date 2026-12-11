@extends('layouts.app')

@section('title', 'Add Category | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add New Category</h2>
    <p class="text-muted">Create a new product category.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name *</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Category
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection
