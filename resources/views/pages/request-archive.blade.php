@extends('layouts.app')

@section('content')
<div class="section-heading">
    <div>
        <p class="eyebrow">PERSONAL REQUEST FOLDER</p>
        <h1>{{ auth()->user()->name }}’s request archive</h1>
        <p class="muted">Archived requests stay here, including completed requests. Officials can still see and process them.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('requests') }}">Back to My requests</a>
</div>

<form method="get" action="{{ route('requests.archive') }}" class="filter-bar" aria-label="Filter archived requests" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr));align-items:end">
    <div>
        <label for="archive-search">Reference or category</label>
        <input id="archive-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search requests">
    </div>
    <div>
        <label for="archive-category">Paper category</label>
        <select id="archive-category" name="category" style="width:100%;min-width:0">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="archive-from">Submitted from</label>
        <input id="archive-from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
    </div>
    <div>
        <label for="archive-to">Submitted through</label>
        <input id="archive-to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
    </div>
    <div class="stack">
        <button type="submit">Search archive</button>
        <a class="btn btn-secondary" href="{{ route('requests.archive') }}">Clear</a>
    </div>
</form>

@if($rows->total() > 0)
    <p class="muted">Showing {{ $rows->firstItem() }}–{{ $rows->lastItem() }} of {{ $rows->total() }} archived requests.</p>
@endif

<div class="request-list">
    @forelse($rows as $r)
        <article class="panel request-card">
            <div class="stack card-topline">
                <div><p class="eyebrow">{{ $r->reference }}</p><h2>{{ $r->type }}</h2></div>
                <span class="badge status-badge status-{{ Str::slug($r->status) }}">{{ $r->status }}</span>
            </div>
            <p>{{ $r->purpose }}</p>
            <p class="muted">{{ $r->copies }} {{ Str::plural('copy', $r->copies) }} · Submitted {{ $r->created_at->format('M j, Y g:i A') }} · Archived {{ $r->resident_archived_at->format('M j, Y g:i A') }}</p>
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
            <form method="post" action="{{ route('requests.restore', $r) }}">
                @csrf
                <button class="btn-secondary btn-small" type="submit">Return to My requests</button>
            </form>
        </article>
    @empty
        <p class="panel empty">@if($filters['category'] || $filters['from'] || $filters['to'] || $filters['search']) No archived requests match these filters. @else {{ auth()->user()->name }}’s request archive is empty. @endif</p>
    @endforelse
</div>

@if($rows->hasPages())
    <div class="stack" style="justify-content:space-between;margin:1rem 0">
        @if($rows->onFirstPage())
            <span class="muted">Previous</span>
        @else
            <a class="btn btn-secondary" href="{{ $rows->previousPageUrl() }}">Previous</a>
        @endif
        <span class="muted">Page {{ $rows->currentPage() }} of {{ $rows->lastPage() }}</span>
        @if($rows->hasMorePages())
            <a class="btn btn-secondary" href="{{ $rows->nextPageUrl() }}">Next</a>
        @else
            <span class="muted">Next</span>
        @endif
    </div>
@endif
@endsection
