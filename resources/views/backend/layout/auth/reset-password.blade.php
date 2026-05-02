@extends('backend.auth-master')

@section('title', 'Reset Password')

@section('content')
<h4>Reset Password</h4>
<h6 class="font-weight-light">Enter your new password below.</h6>
<form class="pt-3" action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="token" >
    <div class="form-group">
        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="exampleInputEmail1" placeholder="Email Address" value="{{ $email ?? old('email') }}" required readonly>
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <div class="form-group">
        <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="exampleInputPassword1" placeholder="New Password" required autofocus>
        @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <div class="form-group">
        <input type="password" name="password_confirmation" class="form-control form-control-lg" id="exampleInputPassword2" placeholder="Confirm New Password" required>
    </div>
    <div class="mt-3 d-grid gap-2">
        <button type="submit" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">RESET PASSWORD</button>
    </div>
</form>
@endsection
