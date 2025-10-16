@extends('layouts.admin.master')
@section('services')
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
                    <h4>Services</h4>
                    <a href="{{ url('admin/services/create') }}" class="btn btn-primary">Add Service</a>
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
                                <th>Image_1</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($services as $service)
                                <tr>
                                    <td>{{ $service->id }}</td>
                                     <td>{{ $service->order }}</td>
                                        <td>
                                        <span class="badge {{ $service->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($service->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $service->title }}</td>
                                    <td>{{ $service->slug }}</td>
                                    <td>{{ $service->short_description }}</td>
                                    <td>{{ $service->description }}</td>
                                    <td>{{ $service->image }}</td>
                                    <td>{{ $service->image_1 }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('services.show', $service->id) }}" class="btn btn-sm btn-info text-white">Show</a>
                                            <a href="{{ route('services.edit', $service->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('services.destroy', $service->id) }}" method="POST" >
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
