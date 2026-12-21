@extends('layouts.app')

@section('content')

@if(auth()->check()&&auth()->user()->role==='resident')<section class="hero"><h1>Hello, {{ explode(' ',auth()->user()->name)[0] }}</h1><p>Request barangay papers and track progress online.</p><a class="btn alt" href="{{ route('requests.new') }}">Request a paper</a></section>
@elseif(auth()->check()&&auth()->user()->role==='official')<section class="hero"><h1>Barangay office</h1><p>Manage requests, announcements, feedback and schedule.</p><a class="btn" href="{{ route('queue') }}">Open requests</a> <a class="btn alt" href="{{ route('announcements.new') }}">Post announcement</a></section>
@else<section class="hero"><h1>Barangay papers, online</h1><p>Request clearances and certificates, then track them until ready.</p><a class="btn alt" href="{{ route('login') }}">Log in</a> <a class="btn" href="{{ route('register') }}">Create resident account</a></section>
@endif
@if(auth()->user()?->isOfficial() && $pendingRequestCount > 0)
<section class="request-notification" role="status" aria-live="polite">
    <span class="request-notification-count">{{ $pendingRequestCount }}</span>
    <div class="request-notification-copy">
        <strong>{{ $pendingRequestCount === 1 ? 'New request needs review' : 'New requests need review' }}</strong>
        <span>{{ $pendingRequestCount }} {{ Str::plural('request', $pendingRequestCount) }} waiting for an official.</span>
    </div>
    <a class="btn btn-small" href="{{ route('queue', ['filter' => 'Pending']) }}">Review requests</a>
</section>
@endif
@if(auth()->user()?->isOfficial() && $pendingResidentRequestArchiveCount > 0)
<section class="request-notification" role="status" aria-live="polite">
    <span class="request-notification-count">{{ $pendingResidentRequestArchiveCount }}</span>
    <div class="request-notification-copy">
        <strong>{{ $pendingResidentRequestArchiveCount === 1 ? 'Request archive alert' : 'Request archive alerts' }}</strong>
        <span>{{ $pendingResidentRequestArchiveCount }} {{ Str::plural('request', $pendingResidentRequestArchiveCount) }} completed, timed out, or archived by residents.</span>
    </div>
    <a class="btn btn-small" href="{{ route('resident-request-notifications') }}">Review archive alerts</a>
</section>
@endif
<div class="grid"><section class="panel"><h2>Latest announcements</h2>
@forelse($announcements as $a)<p><a href="{{ route('announcements.show',$a) }}">{{ $a->title }}</a> <span class="muted">{{ $a->created_at->format('M j, Y') }}</span></p>
@empty<p>No announcements yet.</p>
@endforelse</section><section class="panel"><h2>Officials today</h2>
@forelse($schedule as $s)<p>{{ $s->official->position }} — {{ $s->status }} {{ $s->note }}</p>
@empty<p>No schedule posted.</p>
@endforelse<a href="{{ route('availability') }}">Open calendar</a></section></div>
<section class="panel"><h2>Recent feedback</h2>
@forelse($feedback as $f)<p><b>{{ $f->category }}</b>: {{ $f->message }} 
@if($f->reply)<br><small>Office reply: {{ $f->reply }}</small>
@endif</p>
@empty<p>No feedback yet.</p>
@endforelse<a href="{{ route('feedback') }}">See all feedback</a></section>
@endsection

