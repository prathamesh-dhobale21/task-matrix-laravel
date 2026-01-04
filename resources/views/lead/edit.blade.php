@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2>Edit Lead</h2>
            <form method="POST" action="{{ route('leads.update', $lead) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Name *</label>
                    <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $lead->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $lead->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone *</label>
                    <input name="phone" type="text" pattern="[0-9]{10}" maxlength="10" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $lead->phone) }}" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4">{{ old('message', $lead->message) }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Attachment (optional)</label>
                    @if($lead->attachment)
                        <div class="mb-2"><a href="{{ asset('storage/' . $lead->attachment) }}" target="_blank">View current attachment</a></div>
                    @endif
                    <input name="attachment" type="file" accept=".pdf,.csv,.doc,.docx" class="form-control @error('attachment') is-invalid @enderror">
                    @error('attachment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('leads.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
