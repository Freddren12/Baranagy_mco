@extends('layouts.app')

@section('content')
<div class="section-heading">
    <div><p class="eyebrow">OFFICE WORKSPACE</p><h1>@if(!empty($resident)){{ $resident->name }}’s requests @else Resident requests @endif</h1><p class="muted">@if(!empty($resident))Requests submitted by this resident.@else Select a resident to review their requests and send status updates.@endif</p></div>
    <a class="btn btn-secondary" href="{{ route('archives','requests') }}">Request archive</a>
</div>
@if(!empty($resident))
    <p><a class="btn btn-secondary" href="{{ route('queue', ['filter' => $filter, 'search' => $search ?: null]) }}">← All residents</a></p>
@endif
<form method="get" class="filter-bar" aria-label="Filter requests">
    @if(!empty($resident))<input type="hidden" name="resident" value="{{ $resident->id }}">@endif
    <label for="filter">Show</label>
    <select id="filter" name="filter" onchange="this.form.submit()">
        <option value="open" @selected($filter === 'open')>Open requests</option>
        @foreach($statuses as $status)
            <option value="{{ $status }}" @selected($filter === $status)>{{ $status }}</option>
        @endforeach
        <option value="all" @selected($filter === 'all')>All active</option>
    </select>
    @if(empty($resident))
        <label for="resident-search">Resident</label>
        <input id="resident-search" type="search" name="search" value="{{ $search }}" placeholder="Search resident name">
        <button type="submit">Search</button>
        @if($search)<a class="btn btn-secondary" href="{{ route('queue', ['filter' => $filter]) }}">Clear</a>@endif
    @endif
</form>
@if(empty($resident))
    <section class="archive-resident-list" aria-label="Residents with requests">
        @forelse($residents as $residentRow)
            <a class="panel archive-resident-option" href="{{ route('queue', ['filter' => $filter, 'resident' => $residentRow->id]) }}">
                <span class="archive-resident-name">{{ $residentRow->name }}</span>
                <span aria-hidden="true">›</span>
            </a>
        @empty
            <p class="panel empty">No residents have requests matching this filter.</p>
        @endforelse
    </section>
    @if($residents->hasPages())<div class="stack archive-pagination">{{ $residents->links() }}</div>@endif
@else
<div id="request-list" class="request-list">
    @forelse($rows as $r)
        <article class="panel request-card" data-request-id="{{ $r->id }}">
            <div class="stack card-topline">
                <div><p class="eyebrow">{{ $r->reference }}</p><h2>{{ $r->type }}</h2></div>
                <span class="badge status-badge status-{{ Str::slug($r->status) }}">{{ $r->status }}</span>
            </div>
            <div class="resident-details"><strong>{{ $r->user->name }}</strong><span>{{ $r->user->address }}</span>@if($r->user->contact)<a href="tel:{{ $r->user->contact }}">{{ $r->user->contact }}</a>@endif</div>
            <p>{{ $r->purpose }}</p>
            <p class="muted">{{ $r->copies }} {{ Str::plural('copy', $r->copies) }} · Submitted {{ $r->created_at->format('M j, Y g:i A') }}@if($r->pickup_date) · Pickup requested {{ $r->pickup_date->format('M j, Y') }}@endif</p>
            @if($r->attachment_path)
                <p><a class="attachment-link" href="{{ route('requests.attachment', $r) }}">View supporting file · {{ $r->attachment_original_name }}</a></p>
            @endif
            <form method="post" action="{{ route('requests.update',$r) }}" class="request-update-form" data-track-unsaved>
                @csrf
                @method('PATCH')
                <div class="grid form-grid">
                    <div><label for="status-{{ $r->id }}">Request status</label><select id="status-{{ $r->id }}" name="status">
                        @foreach($statuses as $status)
                            @if($status !== 'Released' || $r->status === 'Released')<option value="{{ $status }}" @selected($r->status === $status)>{{ $status }}</option>@endif
                        @endforeach
                    </select></div>
                    <div><label for="remarks-{{ $r->id }}">Note to resident</label><input id="remarks-{{ $r->id }}" name="remarks" value="{{ $r->remarks }}" maxlength="1000" placeholder="Optional office note"></div>
                </div>
                <div class="stack card-actions"><button>Save update</button></div>
            </form>
            <form method="post" action="{{ route('archive',['type'=>'requests','id'=>$r->id]) }}" class="archive-action">@csrf<button type="submit" class="btn-outline btn-small">Archive request</button></form>
            @if($r->status_changed_at)
                <p class="muted status-history">Last changed {{ $r->status_changed_at->format('M j, Y g:i A') }}@if($r->statusChangedBy) by {{ $r->statusChangedBy->name }}@endif</p>
            @endif
        </article>
    @empty
        <p class="panel empty">No requests match this filter.</p>
    @endforelse
</div>
@endif
@endsection

