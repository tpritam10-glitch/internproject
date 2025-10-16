@extends('layouts.admin.master')
@section('team')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Create Team Member</h4>
                    <a href="{{ route('teams.index') }}" class="btn btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input value="{{ $team->order }}" name="order" id="order" class="form-control" placeholder="Enter display order" min="0">
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="" selected disabled>-- Select Status --</option>
                                <option value="active" {{ $team->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $team->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input value="{{ $team->name }}" type="text" name="name" id="name" class="form-control" placeholder="Enter team member name" required>
                        </div>

                        {{-- Position --}}
                        <div class="mb-3">
                            <label for="position" class="form-label">Position</label>
                            <input value="{{ $team->position }}" type="text" name="position" id="position" class="form-control" placeholder="Enter position or role" required>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="4" class="form-control" placeholder="Enter short bio or description">{{ $team->description }}</textarea>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Profile Image</label>
                            <input value="{{ $team->image }}" type="file" name="image" id="image" class="form-control">
                            <small class="text-muted">Upload a professional profile image (recommended: 400x400px).</small>
                        </div>

                        {{-- Facebook --}}
                        <div class="mb-3">
                            <label for="facebook" class="form-label">Facebook</label>
                            <input value="{{ $team->facebook }}" type="url" name="facebook" id="facebook" class="form-control" placeholder="https://facebook.com/username">
                        </div>

                        {{-- Twitter --}}
                        <div class="mb-3">
                            <label for="twitter" class="form-label">Twitter</label>
                            <input value="{{ $team->twitter }}" type="url" name="twitter" id="twitter" class="form-control" placeholder="https://twitter.com/username">
                        </div>

                        {{-- Instagram --}}
                        <div class="mb-3">
                            <label for="instagram" class="form-label">Instagram</label>
                            <input value="{{ $team->instagram }}" type="url" name="instagram" id="instagram" class="form-control" placeholder="https://instagram.com/username">
                        </div>

                        {{-- WhatsApp --}}
                        <div class="mb-3">
                            <label for="whatsapp" class="form-label">WhatsApp</label>
                            <input value="{{ $team->whatsapp }}" type="text" name="whatsapp" id="whatsapp" class="form-control" placeholder="+1234567890">
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input value="{{ $team->email }}" type="email" name="email" id="email" class="form-control" placeholder="example@email.com">
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Edit Team Member</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
