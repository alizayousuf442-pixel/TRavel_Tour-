<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
     protected $fillable = [
        'title','excerpt','content','slug','category','image','author_name','author_image'
    ];

    public function comments(){
        return $this->hasMany(Comment::class);
    }
}
