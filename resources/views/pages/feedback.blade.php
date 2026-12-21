@extends('layouts.app')

@section('content')
<div class="stack"><div><p class="muted">COMMUNITY VOICE</p><h1>Resident feedback</h1></div>
@auth 
@if(auth()->user()->role==='official')<span class="spacer"></span><a href="{{ route('archives','feedback') }}">Archived feedback</a>
@endif 
@endauth</div><div class="grid"><section>
@forelse($rows as $f)<article class="panel"><div class="stack"><span class="badge">{{ $f->category }}</span><span class="muted">{{ $f->created_at->format('M j, Y') }}</span></div><p>{{ $f->message }}</p><small class="muted">{{ $f->user?->name??'Anonymous' }}</small>
@if($f->reply)<p><b>Office reply · {{ $f->replier?->position??'Barangay office' }}:</b><br>{{ $f->reply }}</p>
@endif 
@auth 
@if(auth()->user()->role==='official')<form method="post" action="{{ route('feedback.reply',$f) }}">@csrf @method('PATCH')<textarea name="reply" placeholder="Write an official response" required>{{ $f->reply }}</textarea><div class="stack"><button>Post response</button><span class="spacer"></span><button class="ghost small" formaction="{{ route('archive',['type'=>'feedback','id'=>$f->id]) }}" formmethod="post">Archive</button></div></form>
@endif 
@endauth</article>
@empty<p class="panel empty">No feedback has been shared.</p>
@endforelse</section><section class="panel">
@auth 
@if(auth()->user()->role==='resident')<h2>Share feedback</h2><p class="muted">Suggestions, concerns, compliments, and questions help us improve.</p><form method="post" action="{{ route('feedback.create') }}">@csrf<label>Category</label><select name="category">
@foreach($categories as $c)<option>{{ $c }}</option>
@endforeach</select><label>Message</label><textarea name="message" required></textarea><label><input type="checkbox" name="anonymous" value="1" style="width:auto"> Post anonymously</label><p class="muted">Anonymous submissions do not store your account ID.</p><button>Post feedback</button></form>
@elseif(auth()->user()->role==='official')<p>Respond to residents under their posts.</p>
@endif 
@else<p><a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">create a resident account</a> to share feedback.</p>
@endauth</section></div>
@endsection

