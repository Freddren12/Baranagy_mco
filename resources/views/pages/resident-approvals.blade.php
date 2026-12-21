@extends('layouts.app')

@section('content')
<div class="section-heading">
    <div>
        <p class="eyebrow">ACCOUNT REVIEW</p>
        <h1>Resident account approvals</h1>
        <p class="muted">Approve resident accounts before they can log in and use the portal.</p>
    </div>
</div>

<div class="announcement-list">
    @forelse($residents as $resident)
        <article class="panel announcement-card">
            <div class="stack announcement-meta">
                <span class="badge">Awaiting approval</span>
                <span class="muted">Registered {{ $resident->created_at->format('M j, Y g:i A') }}</span>
            </div>
            <h2>{{ $resident->name }}</h2>
            <p class="muted">{{ $resident->address }}@if($resident->contact) · {{ $resident->contact }}@endif</p>
            <p>Username: <strong>{{ $resident->username }}</strong></p>
            <div class="stack card-actions">
                <form method="post" action="{{ route('residents.approve', $resident) }}">
                    @csrf
                    <button type="submit">Approve account</button>
                </form>
                <form method="post" action="{{ route('residents.deny', $resident) }}" onsubmit="return confirm('Deny this request and permanently delete the pending resident account?')">
                    @csrf
                    @method('DELETE')
                    <button class="danger" type="submit">Deny and delete</button>
                </form>
            </div>
        </article>
    @empty
        <p class="panel empty">There are no resident accounts waiting for approval.</p>
    @endforelse
</div>
@endsection
