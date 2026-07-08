@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow mb-4">
        <div class="card-header">
            <h4>Create Payment</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('backend.payments.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <!-- Payment Name -->
                <div class="mb-3">
                    <label class="form-label">Payment Name</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="eg. Wave Pay, KPay">

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Payment Logo -->
                <div class="mb-3">
                    <label class="form-label">Payment Logo</label>

                    <input type="file"
                           name="logo"
                           accept="image/*"
                           class="form-control @error('logo') is-invalid @enderror">

                    @error('logo')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        Save Payment
                    </button>

                    <a href="{{ route('backend.payments.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection