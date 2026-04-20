<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Define the fields that are mass assignable, such as the category name and its URL-friendly slug
    protected $fillable = ['name', 'slug'];

    // Define the one-to-many relationship: A category can have many associated videos
    public function videos()
    {
        return $this->hasMany(Video::class);
    }
}
