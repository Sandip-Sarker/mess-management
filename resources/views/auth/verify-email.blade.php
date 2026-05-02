@extends('backend.auth-master')

@section('title', 'Verify Email')

@section('content')
<h4>Verify Email</h4>
<div class="mb-4 font-weight-light">
    Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
</div>

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success" role="alert">
        A new verification link has been sent to the email address you provided during registration.
    </div>
@endif

<div class="mt-4 d-flex justify-content-between align-items-center">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-gradient-primary">Resend Verification Email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-link text-black">Log Out</button>
    </form>
</div>
@endsection
