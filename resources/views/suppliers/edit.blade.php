@extends('layouts.app')

@section('title', 'Edit Supplier | POS System')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Edit Supplier</h2>
    <p class="text-muted">Update supplier information and status.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Supplier Name *</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name', $supplier->name) }}"
                       maxlength="255" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Company Name</label>
                <input type="text" name="company_name"
                       class="form-control"
                       value="{{ old('company_name', $supplier->company_name) }}"
                       maxlength="255">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone"
                       class="form-control"
                       value="{{ old('phone', $supplier->phone) }}"
                       maxlength="30">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email', $supplier->email) }}"
                       maxlength="255">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <textarea name="address"
                          class="form-control"
                          rows="3">{{ old('address', $supplier->address) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" @selected(old('status', $supplier->status) === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(old('status', $supplier->status) === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Supplier
            </button>

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </form>

        <hr>

        @if($supplier->status === 'active')
            <form method="POST"
                  action="{{ route('suppliers.destroy', $supplier) }}"
                  onsubmit="return confirm('Deactivate this supplier?')">
                @csrf
                @method('DELETE')

                <button class="btn btn-outline-danger">
                    Deactivate Supplier
                </button>
            </form>
        @endif

    </div>
</div>

@endsection