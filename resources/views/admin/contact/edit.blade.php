@extends('layouts.admin.master')
@section('contact')
@section('main')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Edit Contact Message</h4>
                    <a href="{{ route('contact.index') }}" class="btn btn-secondary">Back</a>
                </div>

                <div class="card-body">
                    {{-- IMPORTANT: Include contact ID and PUT method --}}
                    <form action="{{ route('contact.update', $contact->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ $contact->name }}" class="form-control" placeholder="Enter full name" required>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ $contact->email }}" class="form-control" placeholder="Enter email address" required>
                        </div>

                        {{-- Phone --}}
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" name="phone" id="phone" value="{{ $contact->phone }}" class="form-control" placeholder="Enter phone number">
                        </div>

                        {{-- City --}}
                        <div class="mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" name="city" id="city" value="{{ $contact->city }}" class="form-control" placeholder="Enter city name">
                        </div>

                        {{-- Course --}}
                        <div class="mb-3">
                            <label for="course" class="form-label">Course</label>
                            <input type="text" name="course" id="course" value="{{ $contact->course }}" class="form-control" placeholder="Enter course name or interest">
                        </div>

                        {{-- Message --}}
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea name="message" id="message" rows="3" class="form-control" placeholder="Enter your message or inquiry" required>{{ $contact->message }}</textarea>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Update Contact</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
