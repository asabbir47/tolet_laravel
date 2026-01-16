@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Post New Property</h2>

    {{-- Success message --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('properties.store') }}">
        @csrf

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ old('title') }}"
                required
            >
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="description"
                class="form-control"
                rows="3"
            >{{ old('description') }}</textarea>
        </div>

        {{-- Address --}}
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input
                type="text"
                name="address"
                class="form-control"
                value="{{ old('address') }}"
                required
            >
        </div>

        {{-- Rent --}}
        <div class="mb-3">
            <label class="form-label">Monthly Rent</label>
            <input
                type="number"
                name="rent_price"
                class="form-control"
                value="{{ old('rent_price') }}"
                min="0"
                required
            >
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>
                    Available
                </option>
                <option value="rented" {{ old('status') === 'rented' ? 'selected' : '' }}>
                    Rented
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Create Property
        </button>
    </form>
</div>
@endsection
