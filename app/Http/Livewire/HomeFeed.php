<?php

namespace App\Http\Livewire;

use App\Models\Post;
use App\Models\User;
use App\Services\FollowRecommendationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class HomeFeed extends Component
{
   

    public $amount = 20;
    public $search = '';

    public $loadingMore = false;
    public function loadMore()
    {
        if(!auth()->check()) {
            return;
        }

        if($this->loadingMore) return;

        $this->loadingMore = true;
        $this->amount += 20;
        $this->loadingMore = false;
       
    }

    // اعادة التصفير عند البحث الجديد
    public function submitSearch()
    {
        $this->amount = 20;
    }

 public $showFull = false; // الحالة الافتراضية: النص مقصوص

public function showFullContent()
{
    $this->showFull = true; // عند الضغط، اجعل الحالة "عرض كامل"
}

    public function render(FollowRecommendationService $recommendationService)
{
    $authUser = auth()->user();
    $authId = $authUser ? $authUser->id : null;

    // 1. كاش المنشورات المشاهدة (Seen Posts) لتقليل الضغط على جدول المشاهدات
    $seenPostIds = $authId ? Cache::remember("user_seen_posts_{$authId}", now()->addMinutes(5), function () use ($authId) {
        return DB::table('post_views')
            ->where('user_id', $authId)
            ->where('created_at', '>', now()->subDays(1))
            ->pluck('post_id')
            ->toArray();
    }) : [];

    $query = Post::query()
        ->select(['posts.*']) 
        ->leftJoin('follows', function($join) use ($authId) {
            $join->on('posts.user_id', '=', 'follows.followed_id')
                 ->where('follows.follower_id', '=', $authId);
        })
        ->leftJoin('user_interactions', function($join) use ($authId) {
            $join->on('posts.user_id', '=', 'user_interactions.target_user_id')
                 ->where('user_interactions.user_id', '=', $authId);
        })
        ->with([
            'user:id,name,username,profile_image,country,is_private,comment_privacy',
            'images:id,post_id,image',
            'likes:id,likeable_id,likeable_type,user_id',
            'shares:id,post_id,user_id',
            'comments' => fn($q) => $q->whereNull('parent_id')->with('user:id,name,profile_image')->limit(5),
        ])
        ->withCount(['likes', 'shares']);
    
    // منطق البحث
    if ($this->search) {
        $query->where(function($q) {
            $q->where('posts.title_en', 'like', "%{$this->search}%")
              ->orWhere('posts.title_ar', 'like', "%{$this->search}%");
        });
    }

    if ($authUser) {
        $blockedIds = $authUser->getCachedBlockedIds();
        if (!empty($blockedIds)) {
            $query->whereNotIn('posts.user_id', $blockedIds);
        }

        // تحسين الخصوصية بالـ Join
        $query->where(function ($q) use ($authId) {
            $q->whereHas('user', fn($uq) => $uq->where('is_private', false))
              ->orWhereNotNull('follows.id')
              ->orWhere('posts.user_id', $authId);
        });

        // تحويل المصفوفة لنص آمن
        $seenIdsString = !empty($seenPostIds) ? implode(',', array_map('intval', $seenPostIds)) : '0';
        $seed = date('YmdH'); 

        $query->orderByRaw("
            (CASE WHEN posts.user_id = ? THEN 1 ELSE 0 END) ASC,
            (CASE WHEN follows.id IS NOT NULL THEN 0 ELSE 1 END) ASC,
            (CASE WHEN posts.id IN ($seenIdsString) THEN 1 ELSE 0 END) ASC,
            posts.created_at DESC,
            COALESCE(user_interactions.score, 0) DESC,
            RAND($seed) DESC
        ", [$authId]); // تمرير الـ ID عبر Bindings للأمان

    } else {
        $query->whereHas('user', fn($q) => $q->where('is_private', false))
              ->orderByDesc('posts.created_at');
    }

    $posts = $query->take($this->amount)->get();

    // الكاش للمقترحات والمستخدمين العامين (ممتاز جداً)
    $recommendedUsers = Cache::remember('recommended_users_' . $authId, now()->addMinutes(30), function () use ($recommendationService, $authUser) {
        return $authUser ? $recommendationService->suggestUsers($authUser, 10) : collect();
    });

    $users = Cache::remember('general_users_list', now()->addHour(), function () {
        return User::select('id' , 'name' , 'profile_image')->limit(50)->get();
    });

    return view('livewire.home-feed', [
        'posts' => $posts,
        'recommendedUsers' => $recommendedUsers,
        'users' => $users
    ]);
   
    }
}
