<?php

namespace App\Http\Livewire;

use App\Models\Like;
use App\Models\Post;
use App\Models\Share;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class ProfilePosts extends Component
{

    public $userId;
    public $limit = 12;
    public $tab = 'all';

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function setTab($tabName)
    {
        $this->tab = $tabName;
        $this->limit = 12;
    }

    public function loadMore()
    {
        $this->limit += 12;
    }


      public $showFull = false; // الحالة الافتراضية: النص مقصوص

    public function showFullContent()
{
    $this->showFull = true; // عند الضغط، اجعل الحالة "عرض كامل"
}


    public function render()
    {
       $user = User::findOrFail($this->userId);
       $authUser = auth()->user();

       // 1. فحص الحظر أولاً (الأمان قبل البيانات)
       if($authUser && $authUser->id !== $user->id) {
        $blockedIds = $authUser->getCachedBlockedIds();
        if(in_array($user->id, $blockedIds)) {
            return view('livewire.profile-posts', [
                'posts' => collect(),
                'hasMore' => false,
                'isOwner' => false,
                'user' => $user,
                // إرسال مصفوفة فارغة في حالة الحظر
                'counts' => []
            ]);
        }
       }

       // 2. كاش العدادات (Counts Cache) - تُحدث كل ساعتين أو عند التفاعل
       $counts = Cache::remember("user_profile_counts_{$user->id}", now()->addHours(2), function () use ($user) {
        return [
            'posts' => $user->posts()->count(),
            'followers' => $user->followersUsers()->count(),
            'following' => $user->followingUsers()->count(),
            // حساب إجمالي الإعجابات التي تلقاها المستخدم على كل منشوراته
            'total_likes' => Like::where('likeable_type', Post::class)
               ->whereHasMorph('likeable', [Post::class], function($q) use ($user) {
                   $q->where('user_id', $user->id);
                   
               })->count(),
            // حساب إجمالي المشاركات التي تمت لمنشوراته
            'total_shares' => Share::whereHas('post', fn($q) => $q->where('user_id', $user->id))->count(),
        ];
       });

       // 3. كاش المنشورات (نفس منطقك السابق مع تحسين التسمية)
       $chacheKey = "user_profile_{$user->id}_tab_{$this->tab}";
       $posts = Cache::remember($chacheKey, now()->addMinutes(10), function () use ($user) {
        $query = Post::with(['user', 'shares.user', 'images'])
           ->withCount(['likes', 'shares'])
           ->orderByDesc('created_at');

           if($this->tab === 'posts') {
            $query->where('user_id' , $user->id);

           } elseif ($this->tab === 'shares') {
            $query->whereHas('shares', fn($q) => $q->where('user_id', $user->id));

           }else {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereHas('shares', fn($sq) => $sq->where('user_id' , $user->id));
            });

           }
           return $query->take(50)->get();

       });

       $displayedPosts = $posts->take($this->limit);
       $hasMore = $posts->count() >= $this->limit;

       return view('livewire.profile-posts', [
        'posts' => $displayedPosts,
        'hasMore' => $hasMore,
        'isOwner' => $authUser ? $authUser->id === $user->id : false,
        'user' => $user,
        'counts' => $counts,
        'showFull' => $this->showFull
       ]);

    }



    public function toggleLike($postId)
{
    $post = \App\Models\Post::findOrFail($postId);
    $user = auth()->user();
    if (!$user) return redirect()->route('login');

    $like = $post->likes()->where('user_id', $user->id)->first();

    if ($like) {
        $like->delete();
    } else {
        $post->likes()->create(['user_id' => $user->id]);

        // تسجيل التفاعل وإرسال الإشعار (نفس المنطق السابق)
        if ($post->user_id !== $user->id) {
            \App\Models\UserInteraction::recordInteraction($user->id, $post->user_id, 2);
            $post->user->notify(new \App\Notifications\PostLikedNotification($user, $post));
        }
    }
    // Livewire سيعيد رسم الكرت المحدث تلقائياً
}

}
