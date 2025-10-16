@extends('layouts.admin.master')

@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Countries</h4>
                    <a href="{{ route('countries.create') }}" class="btn btn-primary">Add Country</a>
                </div>

                {{-- Table --}}
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>ID</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Title</th>
                                <th>Slug</th>
                                <th>Short Description</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Image 1</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($countries as $country)
                                <tr>
                                    <td>{{ $country->id }}</td>
                                    <td>{{ $country->order }}</td>
                                    <td>{{ ucfirst($country->status) }}</td>
                                    <td>{{ $country->title }}</td>
                                    <td>{{ $country->slug }}</td>
                                    <td>{{ $country->short_description }}</td>
                                    <td>{{ Str::limit($country->description, 50) }}</td>
                                    <td>{{ $country->image }}</td>
                                    <td>{{ $country->image_1 }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2" role="group" aria-label="Actions">
                                            <a href="{{ route('countries.show', $country->id) }}" class="btn btn-sm btn-info">Show</a>
                                            <a href="{{ route('countries.edit', $country->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('countries.destroy', $country->id) }}" method="POST" >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No countries found.</td>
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
