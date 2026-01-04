@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">📋 Leads Management</h2>
            <p class="text-muted">Manage all contact form submissions and inquiries</p>
        </div>
        <div class="gap-2 d-flex">
            <a href="/" class="btn btn-outline-secondary">← Back to Landing</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✓ Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($leads->count() === 0)
        <div class="alert alert-info">
            <strong>No leads yet.</strong> Leads will appear here once they submit the contact form.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Attachment</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leads as $lead)
                    <tr>
                        <td>{{ $lead->id }}</td>
                        <td><strong>{{ $lead->name }}</strong></td>
                        <td><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></td>
                        <td>{{ $lead->phone ?? '—' }}</td>
                        <td>{{ Str::limit($lead->message, 50) ?? '—' }}</td>
                        <td>
                            @if($lead->attachment)
                                <a href="{{ asset('storage/' . $lead->attachment) }}" target="_blank">Attachment</a>
                            @else
                                —
                            @endif
                        </td>
                        <td><small class="text-muted">{{ $lead->created_at->format('M d, Y') }}</small></td>
                        <td>
                            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-warning">✎ Edit</a>
                            <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this lead?')">🗑 Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <nav aria-label="Page navigation">
            {{ $leads->links('pagination::bootstrap-5') }}
        </nav>
    @endif
</div>
@endsection
