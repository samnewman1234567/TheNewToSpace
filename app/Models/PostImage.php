<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PostImage extends Model
{
    use HasFactory;

    protected $fillable = ["post_id","image"];

    public function post(){

        return $this->belongsTo(Post::class);
    }



    // داخل موديل PostImage
public function getImageUrlAttribute()
{
    // التأكد من وجود اسم الصورة والملف في السيرفر
    if ($this->image && Storage::disk('public')->exists('posts/' . $this->image)) {
        return asset('storage/posts/' . $this->image);
    }

    // صورة احتياطية في حال كان الملف مفقوداً (اختياري)
    return asset('storage/posts/defaultImage.jpeg'); 
}


}
