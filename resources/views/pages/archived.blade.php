@extends('layouts.app')

@section('content')
<p class="eyebrow">OFFICE RECORDS</p>
<h1>Archived {{ $type }}</h1>
<div class="stack archive-type-links">
    <a class="btn btn-secondary" href="{{ route('archives','requests') }}">Requests</a>
    <a class="btn btn-secondary" href="{{ route('archives','announcements') }}">Announcements</a>
    <a class="btn btn-secondary" href="{{ route('archives','feedback') }}">Feedback</a>
</div>
<p class="muted">Restore a record to return it to the public or active list.</p>

@if($type === 'requests' && !empty($resident))
    <div class="section-heading">
        <div>
            <p class="eyebrow">RESIDENT FOLDER</p>
            <h2>{{ $resident->name }}</h2>
            <p class="muted">{{ $resident->address }}@if($resident->contact) · {{ $resident->contact }}@endif</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('archives', ['type' => 'requests', 'search' => $filters['search'] ?? null]) }}">← All residents</a>
    </div>

    <form method="get" action="{{ route('archives', 'requests') }}" class="filter-bar archive-search-form" aria-label="Search this resident's archived requests">
        <input type="hidden" name="resident" value="{{ $resident->id }}">
        <div class="archive-search-text">
            <label for="archive-search">Search request history</label>
            <input id="archive-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Reference, category, or purpose">
        </div>
        <div>
            <label for="archive-category">Category</label>
            <select id="archive-category" name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div><label for="archive-from">From</label><input id="archive-from" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></div>
        <div><label for="archive-to">Through</label><input id="archive-to" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></div>
        <div class="stack"><button type="submit">Search</button><a class="btn btn-secondary" href="{{ route('archives', ['type' => 'requests', 'resident' => $resident->id]) }}">Clear</a></div>
    </form>

    <section class="request-list">
        @forelse($rows as $row)
            <article class="panel request-card">
                <div class="stack card-topline"><div><p class="eyebrow">{{ $row->reference }}</p><h2>{{ $row->type }}</h2></div><span class="badge status-badge status-{{ Str::slug($row->status) }}">{{ $row->status }}</span></div>
                <p>{{ $row->purpose }}</p>
                <p class="muted">{{ $row->copies }} {{ Str::plural('copy', $row->copies) }} · Submitted {{ $row->created_at->format('M j, Y g:i A') }} · @if($row->archived_at) Archived {{ $row->archived_at->format('M j, Y g:i A') }}@else New request awaiting official review @endif</p>
                @if($row->attachment_path)<p><a class="attachment-link" href="{{ route('requests.attachment', $row) }}">View supporting file · {{ $row->attachment_original_name }}</a></p>@endif
                @if($row->remarks)<div class="office-note"><strong>Office note</strong><p>{{ $row->remarks }}</p></div>@endif
                @if($row->received_confirmed_at)<p class="muted status-history">Resident confirmed receipt · {{ $row->received_confirmed_at->format('M j, Y g:i A') }}</p>@elseif($row->status === 'Stand by')<p class="muted status-history">Automatically archived after 3 days without receipt confirmation.</p>@endif
                @if($row->archived_at)<form method="post" action="{{ route('archives.restore', ['type' => 'requests', 'id' => $row->id]) }}">@csrf<button class="btn-secondary btn-small">Restore request</button></form>@endif
            </article>
        @empty
            <p class="panel empty">No archived requests match this resident and these filters.</p>
        @endforelse
    </section>
    @if($rows->hasPages())<div class="stack archive-pagination">{{ $rows->links() }}</div>@endif
@elseif($type === 'requests')
    <form method="get" action="{{ route('archives','requests') }}" class="filter-bar archive-resident-search" aria-label="Search archived request folders">
        <div><label for="resident-search">Search residents</label><input id="resident-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Type a resident's name"></div>
        <button type="submit">Search</button>
        @if(!empty($filters['search']))<a class="btn btn-secondary" href="{{ route('archives','requests') }}">Clear</a>@endif
    </form>
    <section class="archive-resident-list" aria-label="Residents with archived requests">
        @forelse($residents as $residentRow)
            <a class="panel archive-resident-option" href="{{ route('archives', ['type' => 'requests', 'resident' => $residentRow->id]) }}">
                <span class="archive-resident-name">{{ $residentRow->name }}@if($residentRow->has_new_requests > 0)<span class="archive-new-request-dot" role="img" aria-label="New request awaiting official review" title="New request awaiting official review"></span>@endif</span>
                <span aria-hidden="true">›</span>
            </a>
        @empty
            <p class="panel empty">No residents with archived requests were found.</p>
        @endforelse
    </section>
    @if($residents->hasPages())<div class="stack archive-pagination">{{ $residents->links() }}</div>@endif
@else
    <section class="panel">
        @forelse($rows as $row)
            <article class="archive-record">
                <h2>{{ $row->title ?? $row->type ?? $row->category }}</h2>
                @if($type === 'requests')<p>{{ $row->user?->name }} · {{ $row->reference }} · {{ $row->status }}@else<p>{{ Str::limit($row->body ?? $row->message,240) }}</p>@endif
                <p class="muted">Archived {{ $row->archived_at?->format('M j, Y g:i A') }}</p>
                <form method="post" action="{{ route('archives.restore',['type'=>$type,'id'=>$row->id]) }}">@csrf<button>Restore record</button></form>
            </article>
        @empty
            <p class="empty">No archived records.</p>
        @endforelse
    </section>
@endif
@endsection
