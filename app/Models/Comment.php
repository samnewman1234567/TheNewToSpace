<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [

        'id',
        'comment_en',
        'comment_ar',
        'user_id',
        'post_id',
        'parent_id',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function post()
    {
        return $this->belongsTo(Post::class);
    }


    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->latest();
    }


    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }


    public function repliesLoop()
    {
        return $this->hasMany(Comment::class, 'parent_id')->with('replies'); // 👈 recursive
    }



    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function isLikedBy(User $user)
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }





    // البلاغات المرتبطة بهذا المنشور 
public function reports()
{
    return $this->morphMany(Report::class, 'reportable');
}


// هل المستخدم الحالي ابلغ عن هذا المنشور 
public function isReportedByAuthUser(): bool
{
    return $this->reports()->where('reporter_id', auth()->id())->exists();
}




public function getReportPreviewAttribute()
{
    return $this->comment_en;
}



}
