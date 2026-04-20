{{-- Explore page displaying videos sorted by popularity (likes and views) --}}
@extends('layouts.app')

@section('content')
    <div class="reveal" style="text-align: center; margin-bottom: 4rem; margin-top: 2rem;">
        <h1 style="font-size: 3.5rem; letter-spacing: -0.05em; background: linear-gradient(135deg, #1e293b, #8b5cf6); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">Trending Videos</h1>
        <p style="color: var(--text-muted); font-size: 1.2rem; max-width: 600px; margin: 0 auto;">
            The most popular and inspiring entrepreneurial stories curated for you.
        </p>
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
            <p style="margin-bottom: 2rem;">When videos become popular, they'll show up here!</p>
            <a href="{{ route('home') }}" class="btn">Go Home</a>
        </div>
    @endif
@endsection
