<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public function latestComment(){
        return $this->morphOne(Comment::class,'commentable')
                    ->latestOfMany();
    }
    public function oldestComment(){
        return $this->morphOne(Comment::class,'commentable')
                    ->oldestOfMany();
    }


    // Define polymorphic relationship: A video can have many comments
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // Allow all attributes to be mass assignable
    protected $guarded = [];
    
    // Disable timestamps
    public $timestamps = false;
}
