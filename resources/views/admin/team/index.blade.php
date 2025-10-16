@extends('layouts.admin.master')
@section('team')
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
                    <h4>Teams</h4>
                    <a href="{{ route('teams.create') }}" class="btn btn-primary">Add Team</a>
                </div>

                {{-- Table --}}
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Order</th>
                                <th>status</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Facebook</th>
                                <th>Twitter</th>
                                <th>Instagram</th>
                                <th>WhatsApp</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($teams as $team)
                                <tr>
                                    <td>{{ $team->id }}</td>
                                    <td>{{ $team->order }}</td>
                                        <td>
                                            <span class="badge {{ $team->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($team->status) }}
                                            </span>
                                        </td>       
                                    <td>{{ $team->name }}</td>
                                    <td>{{ $team->position }}</td>
                                    <td>{{ $team->description }}</td>
                                    <td>{{ $team->image }}</td>
                                    <td>{{ $team->facebook }}</td>
                                    <td>{{ $team->twitter }}</td>
                                    <td>{{ $team->instagram }}</td>
                                    <td>{{ $team->whatsapp }}</td>
                                    <td>{{ $team->email }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('teams.show', $team->id) }}" class="btn btn-sm btn-info text-white">Show</a>
                                            <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('teams.destroy', $team->id) }}" method="POST" >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No team members found.</td>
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
