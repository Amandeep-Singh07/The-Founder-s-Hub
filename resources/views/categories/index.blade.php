{{-- Displays a list of all categories and their video counts --}}
@extends('layouts.app')

@section('content')
    <div class="reveal" style="text-align: center; margin-bottom: 4rem; margin-top: 2rem;">
        <h1 style="font-size: 3.5rem; letter-spacing: -0.05em; background: linear-gradient(135deg, #1e293b, #8b5cf6); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">Browse by Category</h1>
        <p style="color: var(--text-muted); font-size: 1.2rem; max-width: 600px; margin: 0 auto;">
            Dive deep into specific industries, formats, and startup stages.
        </p>
    </div>

    @if($categories->count() > 0)
        <div class="video-grid reveal" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="glass" style="padding: 2.5rem 1.5rem; text-align: center; display: block; text-decoration: none; transition: transform var(--transition), box-shadow var(--transition);">
                    <div style="width: 60px; height: 60px; background: rgba(139, 92, 246, 0.1); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    </div>
                    <h3 style="color: var(--text-main); font-size: 1.4rem; margin-bottom: 0.5rem;">{{ $category->name }}</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0;">{{ $category->videos_count }} Video{{ $category->videos_count != 1 ? 's' : '' }}</p>
                </a>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 4rem; background: var(--surface); border-radius: var(--radius); border: 1px dashed var(--border);">
            <h2 style="color: var(--text-muted);">No categories yet</h2>
            <p style="margin-bottom: 2rem;">When categories are created, they'll show up here!</p>
            <a href="{{ route('home') }}" class="btn">Go Home</a>
        </div>
    @endif

    <style>
        .glass:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.15);
        }
    </style>
@endsection
