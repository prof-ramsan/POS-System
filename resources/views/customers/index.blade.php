@extends('layouts.app')

@section('title', 'Customers | POS System')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage your customer information.</p>
    </div>

    @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            + Add Customer
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <form method="GET" action="{{ route('customers.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-5">
                <input type="text" name="search"
                       class="form-control"
                       placeholder="Search name, phone or email..."
                       value="{{ $search }}">
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="{{ route('customers.index') }}"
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
                        <th>Customer Name</th>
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
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $customers->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $customer->name }}</td>
                            <td>{{ $customer->phone ?: '-' }}</td>
                            <td>{{ $customer->email ?: '-' }}</td>
                            <td>{{ $customer->address ?: '-' }}</td>

                            <td>
                                <span class="badge {{ $customer->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($customer->status) }}
                                </span>
                            </td>

                            @if(in_array(auth()->user()->role->name, ['Admin', 'Manager']))
                                <td>
                                    <a href="{{ route('customers.edit', $customer) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No customers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $customers->links() }}

    </div>
</div>

@endsection