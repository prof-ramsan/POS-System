@extends('layouts.app')

@section('title', 'Categories | POS System')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Categories</h2>
        <p class="text-muted mb-0">Manage your product categories.</p>
    </div>

    @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + Add Category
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
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Status</th>
                        @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>
                                <span class="badge {{ $category->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($category->status) }}
                                </span>
                            </td>

                            @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                                <td>
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}

    </div>
</div>

@endsection
