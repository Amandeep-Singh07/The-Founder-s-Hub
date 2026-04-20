{{-- Form to edit an existing video's details --}}
@extends('layouts.app')

@section('content')

<div class="form-surface reveal">
    <h2 style="text-align: center; margin-bottom: 2rem;">Edit Video</h2>
    <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">Update the details of this entrepreneurial journey.</p>

    @if ($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem;">
            <ul style="margin-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('videos.update', $video) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label" for="title">Title of the Video</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $video->title) }}" required placeholder="e.g. How I built a $1M startup">
        </div>

        <div class="form-group">
            <label class="form-label" for="entrepreneur_name">Entrepreneur / Founder Name</label>
            <input type="text" id="entrepreneur_name" name="entrepreneur_name" class="form-control" value="{{ old('entrepreneur_name', $video->entrepreneur_name) }}" required placeholder="e.g. Elon Musk">
        </div>

        <div class="form-group">
            <label class="form-label" for="video_url">YouTube or Video URL</label>
            <input type="url" id="video_url" name="video_url" class="form-control" value="{{ old('video_url', $video->video_url) }}" required placeholder="https://youtube.com/watch?v=...">
        </div>

        <div class="form-group">
            <label class="form-label" for="category_id">Category</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">Select a Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $video->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Detailed Description & Idea</label>
            <textarea id="description" name="description" class="form-control" rows="5" required placeholder="What is the business idea? What did they do?">{{ old('description', $video->description) }}</textarea>
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 1rem; padding: 0.8rem;">Update Video</button>
    </form>
</div>

@endsection
