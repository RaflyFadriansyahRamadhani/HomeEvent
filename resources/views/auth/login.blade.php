@extends('layouts.app')

@section('title', 'Login')
@section('body-class', 'page-login')

@section('content')
<section class="login-wrap">
    <div class="login-bg" style="background-image:url('{{ asset('img/hero.jpg') }}')"></div>
    <div class="login-card">
        <h1>Login</h1>
        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label class="cek">
                <input type="checkbox" name="remember" value="1"> Are you sure want to login?
            </label>

            <button class="btn-login" type="submit">Login</button>
        </form>
        <p class="login-note">Not have account as admin? Hubungi pengelola Home Event.</p>
    </div>
</section>
@endsection
