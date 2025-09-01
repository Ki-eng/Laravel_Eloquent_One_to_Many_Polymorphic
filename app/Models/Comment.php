<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    public function commentable(){
        return $this->morphTo();
    }
     // Allow all attributes to be mass assignable
    protected $guarded = [];
    
    // Disable timestamps
    public $timestamps = false;
}
