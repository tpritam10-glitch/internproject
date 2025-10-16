@extends('layouts.admin.master')
@section('pages')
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
                    <h4>Pages</h4>
                    <a href="{{ url('admin/pages/create') }}" class="btn btn-primary">Add Page</a>
                </div>

                {{-- Table --}}
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Order</th>
                                <th>status</th>
                                <th>Title</th>
                                <th>Short_description</th>
                                <th>Description</th>
                                <th>Image_1</th>
                                <th>Image_2</th>
                                <th>Banner_image</th>    
                                <th>Slug</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pages as $page)
                                <tr>
                                    <td>{{ $page->id }}</td>
                                     <td>{{ $page->order }}</td>
                                        <td>
                                        <span class="badge {{ $page->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($page->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $page->title }}</td>
                                    <td>{{ $page->short_description }}</td>
                                    <td>{{ $page->description }}</td>
                                    <td>{{ $page->image_1 }}</td>
                                    <td>{{ $page->image_2 }}</td>
                                    <td>{{ $page->banner_image }}</td>
                                    <td>{{ $page->slug }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('pages.show', $page->id) }}" class="btn btn-sm btn-info text-white">Show</a>
                                            <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('pages.destroy', $page->id) }}" method="POST" >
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
