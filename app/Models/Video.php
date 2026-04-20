<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    // Define the fields that are mass assignable, including standard video details and metrics
    protected $fillable = ['title', 'description', 'video_url', 'entrepreneur_name', 'category_id', 'views', 'likes'];

    // Define the inverse one-to-many relationship: A video belongs to a specific category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
