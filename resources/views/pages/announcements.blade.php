@extends('layouts.app')

@section('content')
<div class="section-heading">
    <div><p class="eyebrow">BARANGAY TAMBONGAN</p><h1>Community announcements</h1><p class="muted">The latest news, advisories, and service updates from your barangay.</p></div>
    @auth
        @if(auth()->user()->isOfficial())
            <div class="stack"><a class="btn" href="{{ route('announcements.new') }}">＋ Post announcement</a><a class="btn btn-secondary" href="{{ route('archives','announcements') }}">View archive</a></div>
        @endif
    @endauth
</div>
<div class="announcement-list">
    @forelse($rows as $a)
        <article class="panel announcement-card">
            <div class="stack announcement-meta">
                <span class="badge">{{ $a->category }}</span>
                @if($a->is_pinned)<span class="badge badge-gold">Pinned</span>@endif
                <span class="muted">{{ $a->created_at->format('M j, Y g:i A') }}</span>
            </div>
            <h2><a href="{{ route('announcements.show',$a) }}">{{ $a->title }}</a></h2>
            <p class="muted">{{ $a->author->position ?? $a->author->name }}
                @if(auth()->user()?->isOfficial() && $a->starts_at) · Starts {{ $a->starts_at->timezone('Asia/Manila')->format('M j, Y g:i A') }} @endif
                @if(auth()->user()?->isOfficial() && $a->ends_at) · Ends {{ $a->ends_at->timezone('Asia/Manila')->format('M j, Y g:i A') }} @endif
            </p>
            <p>{{ Str::limit($a->body,300) }}</p>
            @auth
                @if(auth()->user()->isOfficial())
                    <div class="stack card-actions">
                        <a class="btn btn-small btn-secondary" href="{{ route('announcements.edit', $a) }}">Edit</a>
                        <form method="post" action="{{ route('announcements.pin', $a) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn-small {{ $a->is_pinned ? 'btn-secondary' : 'btn-outline' }}">{{ $a->is_pinned ? 'Unpin' : 'Pin announcement' }}</button>
                        </form>
                        <form method="post" action="{{ route('archive', ['type' => 'announcements', 'id' => $a->id]) }}">
                            @csrf
                            <button class="btn-small btn-outline">Archive</button>
                        </form>
                    </div>
                @endif
            @endauth
        </article>
    @empty
        <p class="panel empty">No announcements have been posted yet.</p>
    @endforelse
</div>
@endsection

