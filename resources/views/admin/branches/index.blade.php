@extends('layouts.admin.master')
@section('branches')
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
                    <h4>Branches</h4>
                    <a href="{{ url('admin/branches/create') }}" class="btn btn-primary">Add Branch</a>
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
                                <th>Description</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Map</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branches as $branch)
                                <tr>
                                    <td>{{ $branch->id }}</td>
                                    <td>{{ $branch->order }}</td>
                                    <td>
                                        <span class="badge {{ $branch->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($branch->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $branch->title }}</td>
                                    <td>{{ Str::limit($branch->description, 50) }}</td>
                                    <td>{{ $branch->email }}</td>
                                    <td>{{ $branch->phone }}</td>
                                    <td>{{ $branch->location }}</td>
                                    <td>{!! $branch->map !!}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('branches.show', $branch->id) }}" class="btn btn-sm btn-info text-white">Show</a>
                                            <a href="{{ route('branches.edit', $branch->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('branches.destroy', $branch->id) }}" method="POST">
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
