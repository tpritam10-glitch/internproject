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

                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <p class="text-muted">{{ $blog->title ?? '—' }}</p>
                            </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <p class="text-muted">{{ $blog->status ?? '—' }}</p>
                        </div>

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <p class="text-muted">{{ $team->name ?? '—' }}</p>
                        </div>

                        {{-- Position --}}
                        <div class="mb-3">
                            <label for="position" class="form-label">Position</label>
                            <p class="text-muted">{{ $team->position ?? '—' }}</p>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <p class="text-muted">{{ $team->description ?? '—' }}</p>
                        </div>

                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Profile Image</label>
                            <p class="text-muted">{{ $team->image ?? '—' }}</p>
                            <small class="text-muted">Upload a professional profile image (recommended: 400x400px).</small>
                        </div>

                        {{-- Facebook --}}
                        <div class="mb-3">
                            <label for="facebook" class="form-label">Facebook</label>
                            <p class="text-muted">{{ $team->facebook ?? '—' }}</p>
                        </div>

                        {{-- Twitter --}}
                        <div class="mb-3">
                            <label for="twitter" class="form-label">Twitter</label>
                            <p class="text-muted">{{ $team->twitter ?? '—' }}</p>
                        </div>

                        {{-- Instagram --}}
                        <div class="mb-3">
                            <label for="instagram" class="form-label">Instagram</label>
                            <p class="text-muted">{{ $team->instagram ?? '—' }}</p>
                        </div>

                        {{-- WhatsApp --}}
                        <div class="mb-3">
                            <label for="whatsapp" class="form-label">WhatsApp</label>
                            <p class="text-muted">{{ $team->whatsapp ?? '—' }}</p>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <p class="text-muted">{{ $team->email ?? '—' }}</p>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
