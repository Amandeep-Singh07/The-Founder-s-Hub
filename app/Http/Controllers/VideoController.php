<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Category;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    // Display the homepage with a list of all videos (and handle search functionality)
    public function index(Request $request)
    {
        $query = Video::with('category')->latest();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('entrepreneur_name', 'like', "%{$search}%");
        }
        $videos = $query->get();
        return view('home', compact('videos'));
    }

    // Display the explore page sorted by top views and likes
    public function explore(Request $request)
    {
        $videos = Video::with('category')
                    ->orderBy('views', 'desc')
                    ->orderBy('likes', 'desc')
                    ->get();
                    
        return view('explore', compact('videos'));
    }

    // Show the form to submit a new video
    public function create()
    {
        $categories = Category::all();
        return view('submit', compact('categories'));
    }

    // Validate and save the created video into the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'video_url' => 'required|url',
            'entrepreneur_name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        Video::create($validated);

        return redirect()->route('home')->with('success', 'Video successfully submitted!');
    }

    // Show details of a specific video and increment its views count
    public function show(Video $video)
    {
        $video->increment('views');
        return view('show', compact('video'));
    }

    // Increment the likes count for a specific video
    public function like(Video $video)
    {
        $video->increment('likes');
        return back()->with('success', 'You liked this video!');
    }

    // Show the form to edit an existing video
    public function edit(Video $video)
    {
        $categories = Category::all();
        return view('edit', compact('video', 'categories'));
    }

    // Validate and update the video details in the database
    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'video_url' => 'required|url',
            'entrepreneur_name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $video->update($validated);

        return redirect()->route('videos.show', $video)->with('success', 'Video successfully updated!');
    }

    // Delete a video from the database
    public function destroy(Video $video)
    {
        $video->delete();
        return redirect()->route('home')->with('success', 'Video successfully deleted!');
    }
}
