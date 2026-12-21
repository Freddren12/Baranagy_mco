@extends('layouts.app')

@section('content')
<div class="section-heading">
    <div><p class="eyebrow">RESIDENT SERVICES</p><h1>My requests</h1><p class="muted">Your requests and updates from the barangay office.</p></div>
    <div class="stack">
        <a class="btn" href="{{ route('requests.new') }}">＋ New request</a>
        <a class="btn btn-secondary" href="{{ route('requests.archive') }}">My archive</a>
    </div>
</div>
<div id="request-list" class="request-list">
    @forelse($rows as $r)
        <article class="panel request-card" data-request-id="{{ $r->id }}">
            <div class="stack card-topline">
                <div><p class="eyebrow">{{ $r->reference }}</p><h2>{{ $r->type }}</h2></div>
                <span class="badge status-badge status-{{ Str::slug($r->status) }}">{{ $r->status }}</span>
            </div>
            <p>{{ $r->purpose }}</p>
            <p class="muted">{{ $r->copies }} {{ Str::plural('copy', $r->copies) }} · Submitted {{ $r->created_at->format('M j, Y g:i A') }}
                @if($r->pickup_date) · Pickup requested {{ $r->pickup_date->format('M j, Y') }} @endif
            </p>
            @if($r->attachment_path)
                <p><a class="attachment-link" href="{{ route('requests.attachment', $r) }}">View supporting file · {{ $r->attachment_original_name }}</a></p>
            @endif
            @if($r->remarks)
                <div class="office-note"><strong>Office note</strong><p>{{ $r->remarks }}</p></div>
            @endif
            @if($r->status_changed_at)
                <p class="muted status-history">Last updated {{ $r->status_changed_at->format('M j, Y g:i A') }}@if($r->received_confirmed_at) · Receipt confirmed by resident @elseif($r->statusChangedBy) · {{ $r->statusChangedBy->position ?? 'Barangay office' }}@elseif($r->status === 'Stand by') · Automatically archived after 3 days without receipt confirmation @endif</p>
            @endif
            @if(in_array($r->status, ['Ready for pickup', 'Stand by'], true) && ! $r->received_confirmed_at)
                <form method="post" action="{{ route('requests.confirm-received', $r) }}" onsubmit="return confirm('Confirm that you received this paper? This completes and archives the request.')">
                    @csrf
                    <button type="submit">Confirm received</button>
                </form>
            @endif
            <form method="post" action="{{ route('requests.archive-item', $r) }}">
                @csrf
                <button class="btn-outline btn-small" type="submit">Archive request</button>
            </form>
        </article>
    @empty
        <p class="panel empty">You haven’t submitted a document request yet. Start a request when you’re ready.</p>
    @endforelse
</div>
@endsection

