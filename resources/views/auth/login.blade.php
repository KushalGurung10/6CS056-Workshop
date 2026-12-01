@extends('layouts.app')

@section('title', 'Login')

@section('content')

<h2>Login</h2>

@if ($errors->any())
<div style="color: red;">
    @foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
</div>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <button type="submit" class="btn">Login</button>
</form>

<p>
    Don't have an account?
    <a href="{{ route('register') }}">Register</a>
</p>

@endsection