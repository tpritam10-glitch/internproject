@extends('layouts.admin.master')
@section('courses')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Courses</h4>
                    <a href="{{ url('admin/courses/create') }}" class="btn btn-primary">Add Course</a>
                </div>

                {{-- Table --}}
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Title</th>
                                <th>Slug</th>
                                <th>Short Description</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($courses as $course)
                                <tr>
                                    <td>{{ $course->id }}</td>
                                    <td>{{ $course->order }}</td>
                                    <td>
                                        <span class="badge {{ $course->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($course->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $course->title }}</td>
                                    <td>{{ $course->slug }}</td>
                                    <td>{{ Str::limit($course->short_description, 50) }}</td>
                                    <td>{{ Str::limit($course->description, 50) }}</td>
                                    <td> <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" class="img-fluid" style="max-height: 100px; object-fit: cover;"></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No branches found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
