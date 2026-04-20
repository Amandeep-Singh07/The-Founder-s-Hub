<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Load categories with the count of videos for nice UI
        $categories = Category::withCount('videos')->get();
        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        // Load videos for this category
        $videos = $category->videos()->with('category')->latest()->get();
        return view('categories.show', compact('category', 'videos'));
    }
}
