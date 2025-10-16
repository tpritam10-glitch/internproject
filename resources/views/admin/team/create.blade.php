@extends('layouts.admin.master')
@section('team')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                {{-- Header --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Create Team Member</h4>
                    <a href="{{ route('teams.index') }}" class="btn btn-secondary">Back</a>
                </div>

                {{-- Body --}}
                <div class="card-body">
                    <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input 
                                type="number" 
                                name="order" 
                                id="order" 
                                class="form-control @error('order') is-invalid @enderror"
                                value="{{ old('order', 0) }}" 
                                min="0"
                                placeholder="Enter display order (optional)">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select 
                                name="status" 
                                id="status" 
                                class="form-select @error('status') is-invalid @enderror" 
                                required>
                                <option value="" disabled {{ old('status') ? '' : 'selected' }}>-- Select Status --</option>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Enter team member name" 
                                required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Position --}}
                        <div class="mb-3">
                            <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="position" 
                                id="position" 
                                class="form-control @error('position') is-invalid @enderror"
                                value="{{ old('position') }}"
                                placeholder="Enter position or role" 
                                required>
                            @error('position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea 
                                name="description" 
                                id="description" 
                                rows="4" 
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Enter short bio or description">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Profile Image</label>
                            <input 
                                type="file" 
                                name="image" 
                                id="image" 
                                class="form-control @error('image') is-invalid @enderror">
                            <small class="text-muted">Recommended size: 400x400px (optional)</small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Facebook --}}
                        <div class="mb-3">
                            <label for="facebook" class="form-label">Facebook</label>
                            <input 
                                type="url" 
                                name="facebook" 
                                id="facebook" 
                                class="form-control @error('facebook') is-invalid @enderror"
                                value="{{ old('facebook') }}"
                                placeholder="https://facebook.com/username">
                            @error('facebook')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Twitter --}}
                        <div class="mb-3">
                            <label for="twitter" class="form-label">Twitter</label>
                            <input 
                                type="url" 
                                name="twitter" 
                                id="twitter" 
                                class="form-control @error('twitter') is-invalid @enderror"
                                value="{{ old('twitter') }}"
                                placeholder="https://twitter.com/username">
                            @error('twitter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Instagram --}}
                        <div class="mb-3">
                            <label for="instagram" class="form-label">Instagram</label>
                            <input 
                                type="url" 
                                name="instagram" 
                                id="instagram" 
                                class="form-control @error('instagram') is-invalid @enderror"
                                value="{{ old('instagram') }}"
                                placeholder="https://instagram.com/username">
                            @error('instagram')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- WhatsApp --}}
                        <div class="mb-3">
                            <label for="whatsapp" class="form-label">WhatsApp</label>
                            <input 
                                type="text" 
                                name="whatsapp" 
                                id="whatsapp" 
                                class="form-control @error('whatsapp') is-invalid @enderror"
                                value="{{ old('whatsapp') }}"
                                placeholder="+1234567890">
                            @error('whatsapp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="example@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Save Team Member</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
