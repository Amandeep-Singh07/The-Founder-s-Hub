{{-- Shows a specific category and all its associated videos --}}
@extends('layouts.app')

@section('content')
    <div class="reveal" style="text-align: center; margin-bottom: 4rem; margin-top: 2rem;">
        <div style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: rgba(139, 92, 246, 0.1); color: var(--primary); border-radius: 50%; margin-bottom: 1rem;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
        </div>
        <h1 style="font-size: 3.5rem; letter-spacing: -0.05em; background: linear-gradient(135deg, #1e293b, #8b5cf6); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">{{ $category->name }}</h1>
        <p style="color: var(--text-muted); font-size: 1.2rem; max-width: 600px; margin: 0 auto 1rem auto;">
            Explore the best stories under the {{ $category->name }} category.
        </p>
        <a href="{{ route('categories.index') }}" style="font-size: 0.9rem; font-weight: 500; text-decoration: none; color: var(--primary);">&larr; Back to all categories</a>
    </div>

    @if($videos->count() > 0)
        <div class="video-grid">
            @foreach($videos as $video)
                <a href="{{ route('videos.show', $video) }}" class="video-card reveal" style="transition-delay: {{ $loop->index * 0.1 }}s">
                    <div class="video-thumbnail">
                        <!-- We extract the video ID roughly if it's YouTube -->
                        @php
                            $youtubeId = '';
                            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $video->video_url, $match)) {
                                $youtubeId = $match[1];
                            }
                        @endphp
                        
                        @if($youtubeId)
                            <img src="https://img.youtube.com/vi/{{ $youtubeId }}/maxresdefault.jpg" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg'" alt="{{ $video->title }}">
                        @else
                            <div style="display: flex; height: 100%; width: 100%; align-items: center; justify-content: center; background: #334155; color: #fff;">
                                <span>Play Video</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-content">
                        <div class="card-avatar">
                            {{ strtoupper(substr(trim($video->entrepreneur_name), 0, 1)) }}
                        </div>
                        <div class="card-text-content">
                            <h3 class="card-title">{{ $video->title }}</h3>
                            <div class="card-meta">
                                {{ $video->entrepreneur_name }}<br>
                                {{ number_format($video->views) }} views &bull; {{ $video->created_at->diffForHumans() }}
                                @if($video->category)
                                    &bull; <span style="color: var(--primary); font-weight: 600;">{{ $video->category->name }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 4rem; background: var(--surface); border-radius: var(--radius); border: 1px dashed var(--border);">
            <h2 style="color: var(--text-muted);">No videos yet</h2>
            <p style="margin-bottom: 2rem;">There are no videos under this category yet.</p>
            <a href="{{ route('categories.index') }}" class="btn">Back to Categories</a>
        </div>
    @endif
@endsection
