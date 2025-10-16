@extends('layouts.admin.master')
@section('countries')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>View Country Details</h4>
                    <a href="{{ route('countries.index') }}" class="btn btn-secondary">Back</a>
                </div>

                {{-- Body --}}
                <div class="card-body">
                    {{-- Order --}}
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <p class="text-muted">{{ $country->order ?? '—' }}</p>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <p class="text-muted text-capitalize">{{ $country->status ?? '—' }}</p>
                    </div>

                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <p class="text-muted">{{ $country->title ?? '—' }}</p>
                    </div>

                    {{-- Slug --}}
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <p class="text-muted">{{ $country->slug ?? '—' }}</p>
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <p class="text-muted">{{ $country->short_description ?? '—' }}</p>
                    </div>

                    {{-- Full Description --}}
                    <div class="mb-3">
                        <label class="form-label">Full Description</label>
                        <p class="text-muted">{!! nl2br(e($country->description ?? '—')) !!}</p>
                    </div>

                    {{-- Main Image --}}
                    <div class="mb-3">
                        <label class="form-label">Main Image</label>
                        @if(!empty($country->image))
                            <img src="{{ asset('storage/' . $country->image) }}" 
                                 alt="{{ $country->title }}" 
                                 class="img-fluid rounded border"
                                 style="max-width: 200px;">
                        @else
                            <p class="text-muted">—</p>
                        @endif
                    </div>

                    {{-- Secondary Image --}}
                    <div class="mb-3">
                        <label class="form-label">Secondary Image</label>
                        @if(!empty($country->image_1))
                            <img src="{{ asset('storage/' . $country->image_1) }}" 
                                 alt="{{ $country->title }}" 
                                 class="img-fluid rounded border"
                                 style="max-width: 200px;">
                        @else
                            <p class="text-muted">—</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
