@extends('layouts.admin.master')

@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Page Details</h4>
                    <a href="{{ route('pages.index') }}" class="btn btn-secondary">Back</a>
                </div>

                {{-- Body --}}
                <div class="card-body">

                    {{-- Order --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Order</label>
                        <p class="text-muted">{{ $page->order ?? '—' }}</p>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <p class="text-muted text-capitalize">{{ $page->status ?? '—' }}</p>
                    </div>

                    {{-- Title --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <p class="text-muted">{{ $page->title ?? '—' }}</p>
                    </div>

                    {{-- Short Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Short Description</label>
                        <p class="text-muted">{{ $page->short_description ?? '—' }}</p>
                    </div>

                    {{-- Full Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Description</label>
                        <p class="text-muted">{!! nl2br(e($page->description)) ?? '—' !!}</p>
                    </div>

                    {{-- Banner Image --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Image</label>
                        @if ($page->banner_image)
                            <div>
                                <img src="{{ asset('uploads/pages/' . $page->banner_image) }}" alt="Banner Image" class="img-fluid rounded" style="max-width: 100%; height: auto;">
                            </div>
                        @else
                            <p class="text-muted">No banner image</p>
                        @endif
                    </div>

                    {{-- Image 1 --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Image 1</label>
                        @if ($page->image_1)
                            <div>
                                <img src="{{ asset('uploads/pages/' . $page->image_1) }}" alt="Image 1" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        @else
                            <p class="text-muted">No image</p>
                        @endif
                    </div>

                    {{-- Image 2 --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Image 2</label>
                        @if ($page->image_2)
                            <div>
                                <img src="{{ asset('uploads/pages/' . $page->image_2) }}" alt="Image 2" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        @else
                            <p class="text-muted">No image</p>
                        @endif
                    </div>

                    {{-- Slug --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Slug</label>
                        <p class="text-muted">{{ $page->slug ?? '—' }}</p>
                    </div>

                </div> {{-- /.card-body --}}
            </div>
        </div>
    </div>
</div>
@endsection
