@extends('layouts.app')

@section('content')
<div class="section-heading"><div><p class="eyebrow">ADMINISTRATION</p><h1>Manage officials</h1><p class="muted">Official accounts can access private resident requests and office tools.</p></div></div>
<section class="panel table-panel"><div class="table-scroll"><table><thead><tr><th>Position</th><th>Name</th><th>Username</th></tr></thead><tbody>
@forelse($rows as $official)
    <tr><td>{{ $official->position }}</td><td>{{ $official->name }}</td><td>{{ $official->username }}</td></tr>
@empty
    <tr><td colspan="3">No officials have been added.</td></tr>
@endforelse
</tbody></table></div></section>
<section class="panel form-panel"><h2>Add official</h2><form method="post" action="{{ route('officials.create') }}" data-track-unsaved>@csrf
    <label for="name">Full name</label><input id="name" name="name" required maxlength="120">
    <label for="position">Position</label><input id="position" name="position" required maxlength="120">
    <label for="username">Username</label><input id="username" name="username" required autocomplete="username" minlength="4" maxlength="20">
    <label for="password">Temporary password</label><input id="password" type="password" name="password" minlength="8" required autocomplete="new-password">
    <label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" required autocomplete="new-password">
    <button>Add official</button>
</form></section>
@endsection

