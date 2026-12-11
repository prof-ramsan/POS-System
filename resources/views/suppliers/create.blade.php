@extends('layouts.app')

@section('title', 'Add Supplier | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Add New Supplier</h2>
    <p class="text-muted">Enter the supplier's information.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Supplier Name *</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       maxlength="255" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Company Name</label>
                <input type="text" name="company_name"
                       class="form-control"
                       value="{{ old('company_name') }}"
                       maxlength="255">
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
                Save Supplier
            </button>

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </form>

    </div>
</div>

@endsection