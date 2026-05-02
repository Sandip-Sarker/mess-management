@extends('backend.auth-master')

@section('title', 'Confirm Password')

@section('content')
<h4>Confirm Password</h4>
<h6 class="font-weight-light mb-4">This is a secure area of the application. Please confirm your password before continuing.</h6>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="form-group">
        <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" placeholder="Password" required autocomplete="current-password">
        @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="mt-3 d-grid gap-2">
        <button type="submit" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">CONFIRM</button>
    </div>
</form>
@endsection
