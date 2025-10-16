@extends('layouts.admin.master')
@section('blogs')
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
                    <h4>Blogs</h4>
                    <a href="{{ url('admin/blogs/create') }}" class="btn btn-primary">Add Blog</a>
                </div>

                {{-- Table --}}
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Short_description</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Featured_image_1</th>
                                <th>Featured_image_2</th>
                                <th>Views</th>
                                <th>Order</th>
                                <th>status</th>
                                <th>Slug</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->id }}</td>
                                    <td>{{ $blog->title }}</td>
                                    <td>{{ $blog->short_description }}</td>
                                    <td>{{ $blog->description }}</td>
                                    <td>{{ $blog->image }}</td>
                                    <td>{{ $blog->featured_image_1 }}</td>
                                    <td>{{ $blog->featured_image_2 }}</td>
                                    <td>{{ $blog->views}}</td>
                                    <td>{{ $blog->order}}</td>
                                      <td>
                                        <span class="badge {{ $blog->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($blog->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $blog->slug}}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-sm btn-info text-white">Show</a>
                                            <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No blog found.</td>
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
