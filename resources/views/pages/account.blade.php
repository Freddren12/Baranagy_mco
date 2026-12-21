@extends('layouts.app')

@section('content')
<section class="panel form-panel">
    <p class="eyebrow">ACCOUNT SETTINGS</p>
    <h1>Your account</h1>
    <p>{{ auth()->user()->name }} · {{ auth()->user()->address ?? auth()->user()->position }}</p>
    <h2>Change password</h2>
    <form method="post" action="{{ route('password.change') }}">
        @csrf
        <label for="old_password">Current password</label>
        <input id="old_password" type="password" name="old_password" autocomplete="current-password" required>
        <label for="new_password">New password</label>
        <input id="new_password" type="password" name="new_password" minlength="8" autocomplete="new-password" required>
        <label for="new_password_confirmation">Confirm new password</label>
        <input id="new_password_confirmation" type="password" name="new_password_confirmation" minlength="8" autocomplete="new-password" required>
        <button>Change password</button>
    </form>
</section>
@endsection

