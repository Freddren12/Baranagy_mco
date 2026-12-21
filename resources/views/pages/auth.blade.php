@extends('layouts.app')

@section('content')

<section class="panel" style="max-width:560px;margin:2rem auto">
    <p class="muted">BARANGAY TAMBONGAN · COMMUNITY SERVICES</p>
    <h1>{{ $mode === 'login' ? 'Welcome back' : 'Create a resident account' }}</h1>
    <form method="post" action="{{ $mode === 'login' ? route('login') : route('register') }}">
        @csrf
        
@if ($mode === 'register')
            <label for="name">Full name</label>
            <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
            <label for="address">Home address</label>
            <input id="address" name="address" value="{{ old('address') }}" required autocomplete="street-address">
            <label for="contact">Contact number <span class="muted">(optional)</span></label>
            <input id="contact" name="contact" value="{{ old('contact') }}" autocomplete="tel">
        
@endif
        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username') }}" required autocomplete="username">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="{{ $mode === 'login' ? 'current-password' : 'new-password' }}">
        
@if ($mode === 'register')
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            <p class="muted">Use at least 8 characters. Usernames can contain letters, numbers, underscores, and periods. A barangay official must approve your account before you can log in.</p>
        
@endif
        <button>{{ $mode === 'login' ? 'Log in' : 'Create account' }}</button>
    </form>
    <p class="muted">{{ $mode === 'login' ? 'New to the portal?' : 'Already have an account?' }}
        <a href="{{ route($mode === 'login' ? 'register' : 'login') }}">{{ $mode === 'login' ? 'Create a resident account' : 'Log in' }}</a>
    </p>
</section>
@endsection

