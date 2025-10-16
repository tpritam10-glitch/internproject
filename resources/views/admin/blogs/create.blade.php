@extends('layouts.admin.master')
@section('blogs')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Create Blog</h4>
                    <a href="{{ url('admin/blogs') }}" class="btn btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ url('admin/blogs') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="Enter blog title" required>
                        </div>

                        {{-- Short Description --}}
                        <div class="mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea name="short_description" id="short_description" rows="2" class="form-control" placeholder="Enter short summary"></textarea>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Full Description</label>
                            <textarea name="description" id="description" rows="4" class="form-control" placeholder="Enter full blog content"></textarea>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Main Image</label>
                            <input type="file" name="image" id="image" class="form-control">
                            <small class="text-muted">Upload the main image for the blog.</small>
                        </div>

                        {{-- Featured Image 1 --}}
                        <div class="mb-3">
                            <label for="featured_image_1" class="form-label">Featured Image 1</label>
                            <input type="file" name="featured_image_1" id="featured_image_1" class="form-control">
                        </div>

                        {{-- Featured Image 2 --}}
                        <div class="mb-3">
                            <label for="featured_image_2" class="form-label">Featured Image 2</label>
                            <input type="file" name="featured_image_2" id="featured_image_2" class="form-control">
                        </div>

                        {{-- Views --}}
                        <div class="mb-3">
                            <label for="views" class="form-label">Views</label>
                            <input type="number" name="views" id="views" class="form-control" placeholder="Enter initial view count" value="0" min="0">
                        </div>

                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input type="number" name="order" id="order" class="form-control" placeholder="Enter display order" min="0">
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="" selected disabled>-- Select Status --</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        {{-- Slug --}}
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" placeholder="Enter SEO-friendly slug (optional)">
                            <small class="text-muted">If left blank, it will be generated automatically from the title.</small>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Save Blog</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
