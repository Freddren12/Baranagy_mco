@extends('layouts.app')

@section('content')
<article class="panel announcement-detail">
    <p class="eyebrow">BARANGAY BULLETIN</p>
    <div class="stack"><span class="badge">{{ $a->category }}</span>@if($a->is_pinned)<span class="badge badge-gold">Pinned</span>@endif</div>
    <h1>{{ $a->title }}</h1>
    <p class="muted">Posted {{ $a->created_at->format('M j, Y g:i A') }} by {{ $a->author->position ?? $a->author->name }}</p>
    @if(auth()->user()?->isOfficial() && ($a->starts_at || $a->ends_at))
        <p class="muted">Visibility: {{ $a->starts_at?->timezone('Asia/Manila')->format('M j, Y g:i A') ?? 'Immediately' }} to {{ $a->ends_at?->timezone('Asia/Manila')->format('M j, Y g:i A') ?? 'No end date' }}</p>
    @endif
    @if($a->photo)<img class="photo announcement-photo" src="{{ Storage::disk('public')->url($a->photo) }}" alt="Photo for {{ $a->title }}">@endif
    <div class="announcement-body">{{ $a->body }}</div>
    <div class="stack card-actions">
        <a class="btn btn-secondary" href="{{ route('announcements') }}">Back to announcements</a>
        @auth
            @if(auth()->user()->isOfficial())
                <a class="btn btn-outline" href="{{ route('announcements.edit', $a) }}">Edit announcement</a>
                <form method="post" action="{{ route('archive',['type'=>'announcements','id'=>$a->id]) }}">
                    @csrf
                    <button class="btn-outline">Archive announcement</button>
                </form>
            @endif
        @endauth
    </div>
</article>
@endsection

