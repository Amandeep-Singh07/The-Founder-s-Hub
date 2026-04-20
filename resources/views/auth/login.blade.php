{{-- User login form --}}
@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 60vh;">
    <div style="width: 100%; max-width: 400px; padding: 2.5rem; background: rgba(255, 255, 255, 0.4); border: 1px solid rgba(255, 255, 255, 0.6); border-radius: 20px; backdrop-filter: blur(16px); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); text-align: center;">
        <h2 style="margin-bottom: 0.5rem; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.8rem;">Welcome Back</h2>
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Log in to discover and share amazing videos.</p>

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; text-align: left; font-size: 0.9rem;">
                <ul style="margin: 0; padding-left: 1.2rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf
            
            <div style="margin-bottom: 1.2rem; text-align: left;">
                <label for="email" style="display: block; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="form-control" style="width: 100%;">
            </div>

            <div style="margin-bottom: 1.5rem; text-align: left;">
                <label for="password" style="display: block; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.5rem; color: var(--text-main);">Password</label>
                <input type="password" id="password" name="password" required class="form-control" style="width: 100%;">
            </div>

            <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                <input type="checkbox" id="remember" name="remember" style="margin-right: 0.5rem; accent-color: var(--primary);">
                <label for="remember" style="font-size: 0.9rem; color: var(--text-secondary); cursor: pointer;">Remember me</label>
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 0.75rem; font-size: 1rem; justify-content: center;">Log In</button>
        </form>

        <p style="margin-top: 2rem; font-size: 0.9rem; color: var(--text-secondary);">
            Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Sign Up</a>
        </p>
    </div>
</div>
@endsection
