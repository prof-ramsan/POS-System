@extends('layouts.app')

@section('title', 'Edit Customer | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Customer</h2>
    <p class="text-muted">Update customer information and status.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('customers.update', $customer) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Customer Name *</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name', $customer->name) }}"
                       maxlength="255" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone"
                       class="form-control"
                       value="{{ old('phone', $customer->phone) }}"
                       maxlength="30">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email', $customer->email) }}"
                       maxlength="255">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <textarea name="address"
                          class="form-control"
                          rows="3">{{ old('address', $customer->address) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" @selected(old('status', $customer->status) === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(old('status', $customer->status) === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Customer
            </button>

            <a href="{{ route('customers.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </form>

        <hr>

        @if($customer->status === 'active')
            <form method="POST"
                  action="{{ route('customers.destroy', $customer) }}"
                  onsubmit="return confirm('Deactivate this customer?')">
                @csrf
                @method('DELETE')

                <button class="btn btn-outline-danger">
                    Deactivate Customer
                </button>
            </form>
        @endif

    </div>
</div>

@endsection