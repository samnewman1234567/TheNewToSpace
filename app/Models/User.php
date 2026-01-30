<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Http\Controllers\FollowRequest;
use App\Http\Controllers\FollowRequetsController;
use App\Models\FollowRequest as ModelsFollowRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'google_id',
        'username',
        'profile_image',
        'name',
        'email',
        'phone',
        'country',
        'password',
        'status',
        'role',
        'bio',
        'is_private',
        'comment_privacy',
        'is_banned',
        'is_founder',
    ];




    public function getRouteKeyName()
    {
        return 'username';
    }


    

    public function isAdmin()
    {
        return $this->role === 'admin';
    }



    public function posts()
    {
        return $this->hasMany(Post::class);
    }


    public function comments()
    {
        return $this->hasMany(Comment::class);
    }


   


















    public function followers()
    {
        return $this->hasMany(Follow::class, 'followed_id');
    }





    public function followings()
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }







    public function followersUsers()
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id');
    }





    public function followingUsers()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id');
    }










    // يتابع مستخدم
    public function follow($userId)
    {
        if (! $this->isFollowing($userId)) {
            $this->followings()->create([
                'followed_id' => $userId
            ]);
        }
    }

    // يلغي المتابعة
    public function unfollow($userId)
    {
        $this->followings()->where('followed_id', $userId)->delete();
    }



    // هل بيتابع مستخدم معين؟
    public function isFollowing($userId)
    {
        return $this->followings()->where('followed_id', $userId)->exists();
    }























    public function shares()
    {
        return $this->hasMany(Share::class);
    }







    public function getProfileImageUrlAttribute()
{
    $default = 'unnamed.png';

    // 1. إذا كان الحقل في قاعدة البيانات فارغاً، أعطِ الصورة الافتراضية فوراً
    if (!$this->profile_image) {
        return asset('storage/avatars/' . $default);
    }


    // 2. جديد: إذا كان الحقل يحتوي على رابط خارجي (مثل جوجل)
    // نتحقق إذا كان النص يبدأ بـ http أو https
    if (filter_var($this->profile_image, FILTER_VALIDATE_URL)) {
        return $this->profile_image;
    }

    // 2. إذا وجد اسم صورة، تأكد أنها موجودة فعلياً في السيرفر
    if (Storage::disk('public')->exists('avatars/' . $this->profile_image)) {
        return asset('storage/avatars/' . $this->profile_image);
    }

    // 3. إذا لم يجد الملف (مثلاً حذفه الآدمن يدوياً)، أعطِ الصورة الافتراضية
    return asset('storage/avatars/' . $default);
}





    public function followRequestsReceived()
    {

        return $this->hasMany(ModelsFollowRequest::class, 'receiver_id');
    }


    public function followRequestsSent()
    {

        return $this->hasMany(ModelsFollowRequest::class, "sender_id");
    }



    // ✅ هل المستخدم أرسل طلب متابعة لمستخدم آخر؟
    public function hasSentRequestTo($userId)
    {
        return \App\Models\FollowRequest::where('sender_id', $this->id)
            ->where('receiver_id', $userId)
            ->exists();
    }



    // ✅ هل المستخدم لديه طلب متابعة معلق من مستخدم آخر؟
    public function hasPendingRequest($userId)
    {
        return \App\Models\FollowRequest::where('sender_id', $this->id)
            ->where('receiver_id', $userId)
            ->where('status', 'pending')
            ->exists();
    }






    // المستخدمين الذين قام هذا المستخدم بحظرهم


    public function blockedUsers()
    {
        return $this->belongsToMany(
            User::class,   // نرجع User نفسه
            'blocks',      // جدول الحظر
            'blocker_id',  // من قام بالحظر
            'blocked_id'   // من تم حظره
        )->withTimestamps();
    }




    // المستخدمين الذين حظروا هذا المستخدم 

    public function blockedBy()
    {
        return $this->belongsToMany(
            User::class,   // نرجع User نفسه
            'blocks',
            'blocked_id',  // أنا تم حظري
            'blocker_id'   // من قام بالحظر
        )->withTimestamps();
    }


    // دوال مساعدة في كتابة الخورزميات


    // هل قام هذا المستخدم بحظر مستخدم معين؟

    public function hasBlocked($userId)
    {


        return $this->blockedUsers()->where('blocked_id', $userId)->exists();
    }



    // هل هذا المستخدم محظور من مستخدم اخر ؟

    public function isBlockedBy($userId)
    {

        return $this->blockedBy()->where('blocker_id', $userId)->exists();
    }




    // فلتر يستبعد المستخدمين المحظورين أو الحاظرين للمستخدم الحالي

    public function scopeWithoutBlocked($query, $authUserId)
    {
        return $query
            // استبعاد المستخدمين الذين قام authUser بحظرهم
            ->whereDoesntHave('blockedBy', function ($q) use ($authUserId) {
                $q->where('blocks.blocker_id', $authUserId);
            })
            // واستبعاد المستخدمين الذين حظروا authUser
            ->whereDoesntHave('blockedUsers', function ($q) use ($authUserId) {
                $q->where('blocks.blocked_id', $authUserId);
            });
    }




    // Saves

    public function savedPosts()
    {
        return $this->belongsToMany(Post::class , "saves")->withTimestamps();
    }








    // Comments setting

    public function canBeCommentedBy($otherUser)
{
    // إذا لم يوجد مستخدم آخر (ضيف أو غير مسجّل الدخول)
    if (!$otherUser) {
        return true;
    }

    // صاحب الحساب نفسه (تأكدنا سابقًا لكن يمكن إبقاء الحماية)
    if ($this->id === $otherUser->id) {
        return true;
    }

   switch ($this->comment_privacy) {
        case 'everyone':
            return true;
        case 'followers_only':
            return $this->followersUsers()->where('follower_id', $otherUser->id)->exists();
        case 'following_each_other':
            return $this->followersUsers()->where('follower_id', $otherUser->id)->exists() &&
                   $this->followingUsers()->where('followed_id', $otherUser->id)->exists();
        case 'nobody':
            return false;
        default:
            return false;
    }
    
}





  // البلاغات الموجهة ضد هذا المستخدم
    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    // البلاغات التي قام هذا المستخدم بإرسالها
    public function sentReports()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }




    public function getCachedBlockedIds()
    {
        return Cache::remember('blocked_ids_' . $this->id, now()->addDay(), function () {
            return DB::table('blocks')
            ->where('blocker_id', $this->id)->pluck('blocked_id')
            ->merge(DB::table('blocks')->where('blocked_id', $this->id)->pluck('blocker_id'))
            ->unique()
            ->toArray();
        });
    }








protected static function booted()
{
    static::created(function ($user) {
        \App\Models\DailyStat::create([
            'type' => 'user',
            'reference_id' => $user->id,
        ]);
    });
}





// داخل ملف app/Models/User.php

public function getCountryCodeShortAttribute()
{
    $countries = [
        'Afghanistan' => 'af', 'Albania' => 'al', 'Algeria' => 'dz', 'Andorra' => 'ad', 'Angola' => 'ao',
        'Argentina' => 'ar', 'Armenia' => 'am', 'Australia' => 'au', 'Austria' => 'at', 'Azerbaijan' => 'az',
        'Bahrain' => 'bh', 'Bangladesh' => 'bd', 'Belarus' => 'by', 'Belgium' => 'be', 'Belize' => 'bz',
        'Bolivia' => 'bo', 'Brazil' => 'br', 'Bulgaria' => 'bg', 'Canada' => 'ca', 'Chile' => 'cl',
        'China' => 'cn', 'Colombia' => 'co', 'Croatia' => 'hr', 'Cuba' => 'cu', 'Cyprus' => 'cy',
        'Czech Republic' => 'cz', 'Denmark' => 'dk', 'Egypt' => 'eg', 'Estonia' => 'ee', 'Ethiopia' => 'et',
        'Finland' => 'fi', 'France' => 'fr', 'Georgia' => 'ge', 'Germany' => 'de', 'Greece' => 'gr',
        'Hungary' => 'hu', 'Iceland' => 'is', 'India' => 'in', 'Indonesia' => 'id', 'Iran' => 'ir',
        'Iraq' => 'iq', 'Ireland' => 'ie', 'Italy' => 'it', 'Japan' => 'jp', 'Jordan' => 'jo',
        'Kazakhstan' => 'kz', 'Kenya' => 'ke', 'Kuwait' => 'kw', 'Lebanon' => 'lb', 'Libya' => 'ly',
        'Malaysia' => 'my', 'Mexico' => 'mx', 'Morocco' => 'ma', 'Netherlands' => 'nl', 'New Zealand' => 'nz',
        'Nigeria' => 'ng', 'Norway' => 'no', 'Oman' => 'om', 'Pakistan' => 'pk', 'Palestine' => 'ps',
        'Peru' => 'pe', 'Philippines' => 'ph', 'Poland' => 'pl', 'Portugal' => 'pt', 'Qatar' => 'qa',
        'Romania' => 'ro', 'Russia' => 'ru', 'Saudi Arabia' => 'sa', 'South Africa' => 'za', 'Spain' => 'es',
        'Sudan' => 'sd', 'Sweden' => 'se', 'Switzerland' => 'ch', 'Syria' => 'sy', 'Thailand' => 'th',
        'Tunisia' => 'tn', 'Turkey' => 'tr', 'Ukraine' => 'ua', 'United Arab Emirates' => 'ae',
        'United Kingdom' => 'gb', 'United States' => 'us', 'Yemen' => 'ye'
    ];

    // نستخدم strtolower و trim لضمان التطابق حتى لو وجدت مسافات
    return $countries[$this->country] ?? 'un'; // 'un' هو علم الأمم المتحدة كافتراضي
}




    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_banned' => 'boolean',
    ];
}















































