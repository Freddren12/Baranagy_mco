@extends('layouts.app')

@section('content')
<section class="panel form-panel">
    <p class="eyebrow">RESIDENT SERVICES</p>
    <h1>Request a barangay paper</h1>
    <p class="muted">Submit your request and check its progress from My requests.</p>
    <form method="post" enctype="multipart/form-data" action="{{ route('requests.create') }}">
        @csrf
        <label for="type">Paper type</label>
        <select id="type" name="type" required>
            @foreach($types as $type)
                <option value="{{ $type }}" @selected(old('type') === $type)>{{ $type }}</option>
            @endforeach
        </select>
        <label for="purpose">Purpose</label>
        <textarea id="purpose" name="purpose" maxlength="2000" required>{{ old('purpose') }}</textarea>
        <div class="grid form-grid">
            <div>
                <label for="copies">Copies</label>
                <input id="copies" type="number" name="copies" value="{{ old('copies', 1) }}" min="1" max="5" required>
            </div>
            <div>
                <label for="pickup_date">Preferred pick-up date</label>
                <input id="pickup_date" type="date" name="pickup_date" value="{{ old('pickup_date') }}" min="{{ today()->toDateString() }}">
            </div>
        </div>
        <label for="attachment">Supporting file <span class="muted">(optional · PDF or image · up to 2 MB)</span></label>
        <input id="attachment" type="file" name="attachment" accept="application/pdf,image/jpeg,image/png,image/webp">
        <div class="stack form-actions">
            <button>Send request</button>
            <a class="btn btn-secondary" href="{{ route('requests') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection

