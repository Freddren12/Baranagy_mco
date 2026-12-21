@extends('layouts.app')

@section('content')
<div class="section-heading">
    <div>
        <p class="eyebrow">OFFICE NOTIFICATIONS</p>
        <h1>Resident archived requests</h1>
        <p class="muted">Residents moved these requests to their personal archive. Requests remain in the office queue.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('queue') }}">Open requests queue</a>
</div>

@if($unreviewedCount > 0)
    <form method="post" action="{{ route('resident-request-notifications.review') }}" class="form-actions">
        @csrf
        <button type="submit">Mark {{ $unreviewedCount }} {{ Str::plural('notification', $unreviewedCount) }} as reviewed</button>
    </form>
@endif

<div class="request-list">
    @forelse($rows as $r)
        <article class="panel request-card">
            <div class="stack card-topline">
                <div><p class="eyebrow">{{ $r->reference }}</p><h2>{{ $r->type }}</h2></div>
                <span class="badge status-badge status-{{ Str::slug($r->status) }}">{{ $r->status }}</span>
            </div>
            <p class="resident-details"><strong>{{ $r->user->name }}</strong><span>{{ $r->user->address }}</span></p>
            <p>{{ $r->purpose }}</p>
            <p class="muted">
                @if($r->received_confirmed_at)
                    Resident confirmed receipt and completed this request · {{ $r->received_confirmed_at->format('M j, Y g:i A') }}
                @elseif($r->status === 'Stand by' && $r->archived_at)
                    Automatically archived after three days without confirmation · {{ $r->archived_at->format('M j, Y g:i A') }}
                @else
                    Resident archived this request · {{ $r->resident_archived_at->format('M j, Y g:i A') }}
                @endif
                · Submitted {{ $r->created_at->format('M j, Y g:i A') }}
            </p>
        </article>
    @empty
        <p class="panel empty">No resident archive activity yet.</p>
    @endforelse
</div>
@endsection
