@extends('layouts.app')

@section('title', 'Register')

@section('content')

<h2>Register</h2>

@if ($errors->any())
<div style="color: red;">
    @foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
</div>
@endif

<form action="{{ route('register') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
    </div>

    <button type="submit" class="btn">Register</button>
</form>

<p>
    Already have an account?
    <a href="{{ route('login') }}">Login</a>
</p>

@endsection