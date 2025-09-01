<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    // one of many polymorphic
    public function bestComment(){
        return $this->morphOne(Comment::class,'commentable')
        ->ofMany('likes','max');
    }
    public function leastComment(){
        return $this->morphOne(Comment::class,'commentable')
        ->ofMany('likes','min');
    }
    public function latestComment(){
        return $this->morphOne(Comment::class,'commentable')
                    ->latestOfMany();
    }
    public function oldestComment(){
        return $this->morphOne(Comment::class,'commentable')
                    ->oldestOfMany();
    }

    // one to many polymorphic  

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
