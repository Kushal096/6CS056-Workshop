@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h1>Login</h1>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        @error('password') <p>{{ $message }}</p> @enderror
    </div>

    <button type="submit">Login</button>
</form>
@endsection