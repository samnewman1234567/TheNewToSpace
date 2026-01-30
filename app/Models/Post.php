<?php

namespace App\Models;

use Dotenv\Util\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [

        'id',
        'post_image',
        'title_en',
        'slug',
        'title_ar',
        'description_en',
        'description_ar',
        'youtube_url',
        'user_id',
        'status',
        'comments_disabled',

    ];

    protected $appends = ['youtube_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }







    public function comments()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }


    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }



    
    public function isLikedBy(?User $user)
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }



    public function shares()
    {
        return $this->hasMany(Share::class);
    }




    public function isSharedBy($user)
    {
        if (! $user) return false;
        return $this->shares()->where('user_id', $user->id)->exists();
    }


    public function images(){
        return $this->hasMany(PostImage::class);
    }



    // saves


    public function saves()
    {
        return $this->hasMany(Save::class);
    }




    public function savedBy()
    {
        return $this->belongsToMany(User::class , 'saves')->withTimestamps();
    }




    // Accessor

    public function getIsSavedAttribute()
    {
        // نتاكد اذا كان المستخدم مسجل دخول

        if(!auth()->check()){
            return false;
        }

        // نتاكد اذا المستخدم الحالي حفظ البوست

        return $this->savedBy()->where('user_id',auth()->id())->exists();
    }




    public function getPostImageUrlAttribute()
{
    // نفحص حقل post_image في جدول posts
    if ($this->post_image && Storage::disk('public')->exists('posts/' . $this->post_image)) {
        return asset('storage/posts/' . $this->post_image);
    }
    return asset('storage/posts/defaultImage.jpeg');
}






    // Comment setting
   public function canAcceptCommentsFrom($user)
{
    if ($user && $user->id === $this->user_id) {
        return true;
    }

    if ($this->comments_disabled) {
        return false;
    }

    // تأكد أن العلاقة user موجودة
    if (!$this->relationLoaded('user') || !$this->user) {
        // لو مش محمّلة، اعتبر البوست عام مبدئيًا
        return true;
    }

    return $this->user->canBeCommentedBy($user);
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
    return $this->description_en;
}






    protected static function booted()
{
    static::created(function ($post) {
        \App\Models\DailyStat::create([
            'type' => 'post',
            'reference_id' => $post->id,
        ]);
    });
}



public function getRouteKeyName()
{
    return 'slug';
}

protected static function boot()
{
    parent::boot();

    // حدث (creating) يتم تنفيذه قبل حفظ المنشور الجديد في قاعة البيانات
    static::creating(function ($post) {
        if(empty($post->slug)) {
            $post->slug = $post->generateUniqueSlug($post->title_en);
        }
    });
}

// دالة لتوليد slug فريد حتى لو تكررت العناوين
private function generateUniqueSlug($title)
{
    // يحول "My Trip To Mars" إلى "my-trip-to-mars"
    $slug = \Illuminate\Support\Str::slug($title);
    $count = static::where('slug', 'LIKE', "{$slug}%")->count();

    return $count ? "{$slug}-" . ($count + 1) : $slug;

}




// داخل كلاس Post
public function getYoutubeIdAttribute()
{
    if (!$this->youtube_url) return null;

    // regex قوي جداً يجلب الـ ID من الروابط الطويلة، المختصرة، وروابط الـ Shorts
    $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i';
    
    if (preg_match($pattern, $this->youtube_url, $match)) {
        return $match[1]; // سيعيد BiyUGtRMX5E
    }

    return null;
}



}
