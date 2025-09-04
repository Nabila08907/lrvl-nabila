@extends('layouts.app')

@section('content')
<div class="auth-container">
    <h2 class="auth-title">Login</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required autofocus>
        </div>
        
        <div class="mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        </div>
        
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember me</label>
        </div>
        
        <button type="submit" class="btn btn-primary w-100">Login</button>
        
        <div class="text-center mt-3">
            <a href="{{ route('register') }}">Don't have an account? Register here</a>
        </div>
    </form>
</div>
@endsection