@extends('layouts.admin.master')
@section('countries')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Edit Country</h4>
                    <a href="{{ route('countries.index') }}" class="btn btn-secondary">Back</a>
                </div>

                {{-- Body --}}
                <div class="card-body">
                    <form action="{{ route('countries.update',$country->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input 
                                type="number" 
                                name="order" 
                                id="order" 
                                class="form-control" 
                                placeholder="Enter display order" 
                                min="0"
                                value="{{ $country->order }}">
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="" disabled selected>-- Select Status --</option>
                                <option value="active" {{ $country->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $country->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input 
                                type="text" 
                                name="title" 
                                id="title" 
                                class="form-control" 
                                placeholder="Enter branch title" 
                                value="{{ $country->title }}" 
                                required>
                        </div>

                        {{-- Slug --}}
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input 
                                type="text" 
                                name="slug" 
                                id="slug" 
                                class="form-control" 
                                placeholder="Auto or custom slug"
                                value="{{ $country->slug }}">
                            <small class="text-muted">If left blank, it can be generated automatically from the title.</small>
                        </div>

                        {{-- Short Description --}}
                        <div class="mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea 
                                name="short_description" 
                                id="short_description" 
                                rows="2" 
                                class="form-control" 
                                placeholder="Enter a short summary">{{ $country->short_description }}</textarea>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Full Description</label>
                            <textarea 
                                name="description" 
                                id="description" 
                                rows="4" 
                                class="form-control" 
                                placeholder="Enter detailed description">{{ $country->description }}</textarea>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Main Image</label>
                            <input 
                                value="{{ $country->image}}"
                                type="file" 
                                name="image" 
                                id="image" 
                                class="form-control">
                            <small class="text-muted">Upload main image (optional)</small>
                        </div>

                        {{-- Image 1 --}}
                        <div class="mb-3">
                            <label for="image_1" class="form-label">Secondary Image</label>
                            <input 
                                value="{{ $country->image_1}}"
                                type="file" 
                                name="image_1" 
                                id="image_1" 
                                class="form-control">
                            <small class="text-muted">Upload secondary image (optional)</small>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Update Country</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
