@extends('layouts.admin.master')

@section('blogs')
@section('main')

<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card shadow-sm">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Blog Details</h4>
                    <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Back</a>
                </div>

                {{-- Body --}}
                <div class="card-body">
                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <p class="text-muted">{{ $blog->title ?? '—' }}</p>
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Short Description</label>
                        <p class="text-muted">{{ $blog->short_description ?? '—' }}</p>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Description</label>
                        <p class="text-muted">{{ $blog->description ?? '—' }}</p>
                    </div>

                    {{-- Image --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Main Image</label><br>
                        @if ($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="Main Image" class="img-fluid rounded shadow-sm" style="max-width: 300px;">
                        @else
                            <p class="text-muted">No image uploaded.</p>
                        @endif
                    </div>

                    {{-- Featured Image 1 --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Featured Image 1</label><br>
                        @if ($blog->featured_image_1)
                            <img src="{{ asset('storage/' . $blog->featured_image_1) }}" alt="Featured Image 1" class="img-fluid rounded shadow-sm" style="max-width: 300px;">
                        @else
                            <p class="text-muted">No featured image uploaded.</p>
                        @endif
                    </div>

                    {{-- Featured Image 2 --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Featured Image 2</label><br>
                        @if ($blog->featured_image_2)
                            <img src="{{ asset('storage/' . $blog->featured_image_2) }}" alt="Featured Image 2" class="img-fluid rounded shadow-sm" style="max-width: 300px;">
                        @else
                            <p class="text-muted">No featured image uploaded.</p>
                        @endif
                    </div>

                    {{-- Views --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Views</label>
                        <p class="text-muted">{{ $blog->views ?? 0 }}</p>
                    </div>

                    {{-- Order --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Order</label>
                        <p class="text-muted">{{ $blog->order ?? '—' }}</p>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label><br>
                        <span class="badge {{ $blog->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($blog->status) }}
                        </span>
                    </div>

                    {{-- Slug --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Slug</label>
                        <p class="text-muted">{{ $blog->slug ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
