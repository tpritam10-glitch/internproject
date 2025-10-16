@extends('layouts.admin.master')

@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Create Page</h4>
                    <a href="{{ route('pages.index') }}" class="btn btn-secondary">Back</a>
                </div>

                {{-- Body --}}
                <div class="card-body">
                    <form action="{{ route('pages.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input 
                                type="number" 
                                name="order" 
                                id="order" 
                                class="form-control @error('order') is-invalid @enderror"
                                value="{{ old('order', 0) }}" 
                                min="0"
                                placeholder="Enter display order (optional)">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select 
                                name="status" 
                                id="status" 
                                class="form-select @error('status') is-invalid @enderror" 
                                required>
                                <option value="" selected disabled>-- Select Status --</option>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="title" 
                                id="title" 
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}"
                                placeholder="Enter page title" 
                                required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Short Description --}}
                        <div class="mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea 
                                name="short_description" 
                                id="short_description" 
                                rows="2" 
                                class="form-control @error('short_description') is-invalid @enderror"
                                placeholder="Enter a short summary">{{ old('short_description') }}</textarea>
                            @error('short_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Full Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Full Description</label>
                            <textarea 
                                name="description" 
                                id="description" 
                                rows="4" 
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Enter detailed content">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Banner Image --}}
                        <div class="mb-3">
                            <label for="banner_image" class="form-label">Banner Image</label>
                            <input 
                                type="file" 
                                name="banner_image" 
                                id="banner_image" 
                                class="form-control @error('banner_image') is-invalid @enderror">
                            <small class="text-muted">Recommended size: 1920x600px (optional)</small>
                            @error('banner_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image 1 --}}
                        <div class="mb-3">
                            <label for="image_1" class="form-label">Image 1</label>
                            <input 
                                type="file" 
                                name="image_1" 
                                id="image_1" 
                                class="form-control @error('image_1') is-invalid @enderror">
                            @error('image_1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image 2 --}}
                        <div class="mb-3">
                            <label for="image_2" class="form-label">Image 2</label>
                            <input 
                                type="file" 
                                name="image_2" 
                                id="image_2" 
                                class="form-control @error('image_2') is-invalid @enderror">
                            @error('image_2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Slug --}}
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input 
                                type="text" 
                                name="slug" 
                                id="slug" 
                                class="form-control @error('slug') is-invalid @enderror"
                                value="{{ old('slug') }}"
                                placeholder="Enter SEO-friendly slug (optional)">
                            <small class="text-muted">If left blank, it will be generated automatically from the title.</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Save Page</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
