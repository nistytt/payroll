@extends('layouts.app_login')

@section('content')
<div class="container">
    <div class="_userForm-div">
        <form method="POST" action="{{ route('login') }}" class="_userForm">
            @csrf
            <div class="_user-form-head">
                <p>Login</p>
            </div>
            <div class="form-group">
                <label class="_dLabel" for="">Email Address</label>
                {{-- <input type="email" class="form-control"> --}}
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group">
                <label class="_dLabel" for="">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group">
                <label class="_cus-checkbox">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}> Remember Me
                        <label class="form-check-label" for="remember">
                            {{ __('Remember Me') }}
                        </label>
                    <span></span>
                </label>
            </div>
            <div class="form-group">
                <button class="btn _btn _btn-block">Login</button>
            </div>
            <div class="text-center">
                <a href="{{ route('password.request') }}">Forgot your password ?</a>
            </div>                        
        </form>
    </div>
</div>
@endsection
