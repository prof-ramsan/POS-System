@extends('layouts.app')

@section('title', 'Suppliers | POS System')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Suppliers</h2>
        <p class="text-muted mb-0">Manage your supplier information.</p>
    </div>

    @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            + Add Supplier
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form method="GET" action="{{ route('suppliers.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-5">
                <input type="text" name="search"
                       class="form-control"
                       placeholder="Search name, company, phone or email..."
                       value="{{ $search }}">
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="{{ route('suppliers.index') }}"
                   class="btn btn-secondary">
                    Clear
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Supplier Name</th>
                        <th>Company</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Status</th>

                        @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $supplier->name }}</td>
                            <td>{{ $supplier->company_name ?: '-' }}</td>
                            <td>{{ $supplier->phone ?: '-' }}</td>
                            <td>{{ $supplier->email ?: '-' }}</td>
                            <td>{{ $supplier->address ?: '-' }}</td>

                            <td>
                                <span class="badge {{ $supplier->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($supplier->status) }}
                                </span>
                            </td>

                            @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                                <td>
                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No suppliers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $suppliers->links() }}

    </div>
</div>

@endsection