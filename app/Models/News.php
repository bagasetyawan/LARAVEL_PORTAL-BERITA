<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $guarded = [];

    public function comments() {
        return $this->hasMany(Comment::class);
    }
    
    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
