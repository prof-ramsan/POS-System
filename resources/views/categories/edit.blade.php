@extends('layouts.app')

@section('title', 'Edit Category | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Category</h2>
    <p class="text-muted">Update category information and status.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name *</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name', $category->name) }}"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" @selected(old('status', $category->status) === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(old('status', $category->status) === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Category
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </form>

        @if($category->products()->doesntExist())
            <hr>
            <form method="POST"
                  action="{{ route('categories.destroy', $category) }}"
                  onsubmit="return confirm('Delete this category?')">
                @csrf
                @method('DELETE')

                <button class="btn btn-outline-danger">
                    Delete Category
                </button>
            </form>
        @endif

    </div>
</div>

@endsection
