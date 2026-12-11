@extends('layouts.app')

@section('title', 'Add Customer | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add New Customer</h2>
    <p class="text-muted">Enter the customer's information.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('customers.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Customer Name *</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       maxlength="255" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone"
                       class="form-control"
                       value="{{ old('phone') }}"
                       maxlength="30">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       maxlength="255">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <textarea name="address"
                          class="form-control"
                          rows="3">{{ old('address') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Customer
            </button>

            <a href="{{ route('customers.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection