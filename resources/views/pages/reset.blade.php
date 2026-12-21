@extends('layouts.app')

@section('content')
<p class="muted">CAPTAIN CONTROLS</p><h1>Reset system data</h1><section class="panel" style="max-width:760px;border-top:4px solid #a34135"><p>This permanently clears the selected records. Official accounts are kept. Archive records when you need to retain them.</p><form method="post" action="{{ route('reset.run') }}" onsubmit="return confirm('Clear the selected data? This cannot be undone.')">@csrf<label>Choose data to clear</label>
@foreach(['requests'=>'Requests and transactions','announcements'=>'Announcements and photos','feedback'=>'Feedback and responses','availability'=>'Officials’ schedule','residents'=>'Resident accounts and their requests'] as $key=>$label)<label style="font-weight:500"><input type="checkbox" name="targets[]" value="{{ $key }}" @checked($key!=='residents') style="width:auto"> {{ $label }} <span class="muted">({{ $counts[$key] }})</span></label>
@endforeach<label>Type RESET to confirm</label><input name="confirm" required autocomplete="off"><label>Your password</label><input name="password" type="password" required><button class="danger">Clear selected data</button></form></section>
@endsection

