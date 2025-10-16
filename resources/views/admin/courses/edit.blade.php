@extends('layouts.admin.master')
@section('courses')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Create Course</h4>
                    <a href="{{ url('admin/courses') }}" class="btn btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ url('admin/courses') }}" method="POST">
                        @csrf

                   
                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input value="{{ $course->order }}" type="number" name="order" id="order" class="form-control" placeholder="Enter display order" min="0">
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="" selected disabled>-- Select Status --</option>
                                <option value="active" {{ $course->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $course->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input value="{{ $course->title }}" type="text" name="title" id="title" class="form-control" placeholder="Enter branch title" required>
                        </div>

                        {{-- Slug --}}
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input value="{{ $course->slug }}" type="text" name="slug" id="slug" class="form-control" placeholder="Enter branch slug" required>
                        </div>

                        {{-- Short Description --}}
                        <div class="mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <textarea name="short_description" id="short_description" rows="2" class="form-control" placeholder="Enter short description">{{ $course->short_description }}</textarea>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Enter branch description">{{ $course->description }}   </textarea>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input value="{{$course->image}}" type="file" name="image" id="image" class="form-control">
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Update Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
