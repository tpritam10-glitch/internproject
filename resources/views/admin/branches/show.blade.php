@extends('layouts.admin.master')
@section('branches')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <h4 class="mb-0">Branch Details</h4>
                    <a href="{{ route('branches.index') }}" class="btn btn-light btn-sm">← Back to List</a>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-muted">Order</h6>
                        <p class="fs-6 fw-semibold">{{ $branch->order ?? '—' }}</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-muted">Status</h6>
                        <span class="badge {{ $branch->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($branch->status) }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-muted">Title</h6>
                        <p class="fs-6 fw-semibold">{{ $branch->title }}</p>
                    </div>

                    @if($branch->description)
                        <div class="mb-3">
                            <h6 class="text-muted">Description</h6>
                            <p>{{ $branch->description }}</p>
                        </div>
                    @endif

                    @if($branch->email)
                        <div class="mb-3">
                            <h6 class="text-muted">Email</h6>
                            <p><a href="mailto:{{ $branch->email }}">{{ $branch->email }}</a></p>
                        </div>
                    @endif

                    @if($branch->phone)
                        <div class="mb-3">
                            <h6 class="text-muted">Phone</h6>
                            <p><a href="tel:{{ $branch->phone }}">{{ $branch->phone }}</a></p>
                        </div>
                    @endif

                    @if($branch->location)
                        <div class="mb-3">
                            <h6 class="text-muted">Location</h6>
                            <p>{{ $branch->location }}</p>
                        </div>
                    @endif

                    @if($branch->map)
                        <div class="mb-3">
                            <h6 class="text-muted">Map</h6>
                            <div class="ratio ratio-16x9">
                                {!! $branch->map !!}
                            </div>
                        </div>
                    @endif

                 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
