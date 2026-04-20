{{-- Display details of a specific video --}}
@extends('layouts.app')

@section('content')
<div class="reveal" style="max-width: 900px; margin: 0 auto;">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('home') }}" style="color: var(--text-muted); display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
            &larr; Back to Directory
        </a>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <a href="{{ route('videos.edit', $video) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Edit Video</a>
            
            <form action="{{ route('videos.destroy', $video) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this video?');" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Delete Video</button>
            </form>
        </div>
    </div>
    
    <div class="glass" style="overflow: hidden; margin-bottom: 2rem;">
        <div style="aspect-ratio: 16/9; background: #000; width: 100%;">
            @php
                $youtubeId = '';
                if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $video->video_url, $match)) {
                    $youtubeId = $match[1];
                }
            @endphp
            
            @if($youtubeId)
                <iframe width="100%" height="100%" src="https://www.youtube.com/embed/{{ $youtubeId }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            @else
                <div style="display:flex; height:100%; align-items:center; justify-content:center; flex-direction: column;">
                    <p style="color:var(--text-muted); margin-bottom: 1rem;">Direct Video Link</p>
                    <a href="{{ $video->video_url }}" target="_blank" class="btn">Open Video Link</a>
                </div>
            @endif
        </div>
        
        <div style="padding: 2.5rem;">
            <div>
                <h1 style="font-size: 1.8rem; margin-bottom: 1rem; line-height: 1.2;">{{ $video->title }}</h1>
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div class="card-avatar" style="width: 48px; height: 48px; font-size: 1.2rem;">
                            {{ strtoupper(substr(trim($video->entrepreneur_name), 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 1.1rem; color: var(--text-main);">
                                {{ $video->entrepreneur_name }}
                            </div>
                            <div style="color: var(--text-muted); font-size: 0.9rem;">
                                {{ number_format($video->views) }} views &bull; {{ $video->created_at->diffForHumans() }}
                                @if($video->category)
                                    &bull; <span style="color: var(--primary); font-weight: 600;">{{ $video->category->name }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.8rem; align-items: center;">
                        <form action="{{ route('videos.like', $video) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn btn-secondary">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 0.5rem;"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg>
                                {{ number_format($video->likes) }}
                            </button>
                        </form>
                    </div>

                </div>
            </div>
            
            <hr style="border: none; border-top: 1px solid var(--border); margin: 2rem 0;">
            
            <div>
                <h3 style="margin-bottom: 1rem;">About the Idea</h3>
                <p style="color: var(--text-muted); line-height: 1.8; white-space: pre-wrap;">{{ $video->description }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
