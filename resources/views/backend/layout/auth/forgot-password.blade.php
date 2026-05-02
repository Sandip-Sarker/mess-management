@extends('backend.auth-master')

@section('title', 'Forgot Password')

@section('content')
<h4>Forgot Password?</h4>
<h6 class="font-weight-light">Enter your email address to reset your password.</h6>
@if (session('status'))
    <div class="alert alert-success" role="alert">
        {{ session('status') }}
    </div>
@endif
<form class="pt-3" action="{{ route('password.email') }}" method="POST">
    @csrf
    <div class="form-group">
        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="exampleInputEmail1" placeholder="Email Address" value="{{ old('email') }}" required autofocus>
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <div class="mt-3 d-grid gap-2">
        <button type="submit" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">SEND RESET LINK</button>
    </div>
    <div class="text-center mt-4 font-weight-light"> Remember your password? <a href="{{ route('login') }}" class="text-primary">Login</a>
    </div>
</form>
@endsection
