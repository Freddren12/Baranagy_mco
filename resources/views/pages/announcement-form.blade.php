@extends('layouts.app')

@section('content')
<section class="panel form-panel">
    <p class="eyebrow">COMMUNITY BULLETIN</p>
    <h1>{{ $announcement ? 'Edit announcement' : 'Post an announcement' }}</h1>
    <form method="post" enctype="multipart/form-data" action="{{ $announcement ? route('announcements.update', $announcement) : route('announcements.create') }}">
        @csrf
        @if($announcement)
            @method('PUT')
        @endif
        <label for="title">Title</label>
        <input id="title" name="title" value="{{ old('title', $announcement?->title) }}" maxlength="180" required>
        <label for="category">Category</label>
        <select id="category" name="category" required>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $announcement?->category ?? 'General') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <label for="body">Announcement</label>
        <textarea id="body" name="body" maxlength="10000" required>{{ old('body', $announcement?->body) }}</textarea>
        <div class="grid form-grid">
            <div>
                <label for="starts_at">Show from <span class="muted">(optional)</span></label>
                <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $announcement?->starts_at?->copy()->timezone('Asia/Manila')->format('Y-m-d\\TH:i')) }}">
            </div>
            <div>
                <label for="ends_at">Hide after <span class="muted">(optional)</span></label>
                <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $announcement?->ends_at?->copy()->timezone('Asia/Manila')->format('Y-m-d\\TH:i')) }}">
            </div>
        </div>
        <label for="photo">Photo <span class="muted">JPG, PNG, or WebP · up to 2 MB</span></label>
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        @if($announcement?->photo)
            <p class="muted">Current photo is kept unless you select a replacement.</p>
        @endif
        <div class="stack form-actions">
            <button>{{ $announcement ? 'Save changes' : 'Publish announcement' }}</button>
            <a class="btn btn-secondary" href="{{ $announcement ? route('announcements.show', $announcement) : route('announcements') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection

