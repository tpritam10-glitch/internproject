@extends('layouts.admin.master')
@section('branches')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Edit Branch</h4>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('branches.update', $branch) }}" method="POST">
                        @csrf
                        @method('PUT')
                   
                        {{-- Order --}}
                        <div class="mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input value="{{$branch->order}}" type="number" name="order" id="order" class="form-control" placeholder="Enter display order" min="0">
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="" selected disabled>-- Select Status --</option>
                                <option value="active"{{ $branch->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive"{{ $branch->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input value="{{$branch->title}}"type="text" name="title" id="title" class="form-control" placeholder="Enter branch title" required>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Enter branch description">{{ $branch->description }}</textarea>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input value="{{ $branch->email }}"  type="email" name="email" id="email" class="form-control" placeholder="Enter branch email">
                        </div>

                        {{-- Phone --}}
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input value="{{ $branch->phone }}"  type="text" name="phone" id="phone" class="form-control" placeholder="Enter branch phone">
                        </div>

                        {{-- Location --}}
                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input value="{{ $branch->location }}" type="text" name="location" id="location" class="form-control" placeholder="Enter branch location">
                        </div>

                        {{-- Map --}}
                        <div class="mb-3">
                            <label for="map" class="form-label">Map URL / Embed Code</label>
                            <textarea name="map" id="map" rows="2" class="form-control" placeholder="Paste Google Maps URL or embed code">{{ $branch->map }}</textarea>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">update Branch</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
