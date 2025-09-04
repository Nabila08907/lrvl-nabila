@extends('layouts.app')

@section('content')
<div class="auth-container">
    <h2 class="auth-title">Register</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required autofocus>
        </div>
        
        <div class="mb-3">
            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
        </div>
        
        <div class="mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        </div>
        
        <div class="mb-3">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100">Register</button>
        
        <div class="text-center mt-3">
            <a href="{{ route('login') }}">Already have an account? Login here</a>
        </div>
    </form>
</div>
@endsection