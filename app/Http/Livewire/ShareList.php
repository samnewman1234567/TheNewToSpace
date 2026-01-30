<?php

namespace App\Http\Livewire;

use App\Models\Share;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ShareList extends Component
{

    public $limit = 20;
    public $search = '';

    public function updatedSearch()
    {
        $this->limit = 20;
    }


    public function loadMore()
    {
        $this->limit += 20;
    }

     public $showFull = false; // الحالة الافتراضية: النص مقصوص

    public function showFullContent()
{
    $this->showFull = true; // عند الضغط، اجعل الحالة "عرض كامل"
}

    public function render()
    {
       $authUser = auth()->user();
        
        // بناء الاستعلام الأساسي مع الربط اللازم للخوارزمية
        $query = Share::query()
            ->join('users', 'users.id', '=', 'shares.user_id')
            ->join('posts', 'posts.id', '=', 'shares.post_id');


            // 🔍 منطق البحث (نفس منطق الكنترولر القديم)
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->whereHas('post', function ($p) {
                    $p->where('title_en', 'like', "%{$this->search}%")
                      ->orWhere('description_en', 'like', "%{$this->search}%")
                      ->orWhereHas('user', function ($u) {
                          $u->where('name', 'like', "%{$this->search}%");
                      });
                })->orWhereHas('user', function ($u) {
                    $u->where('name', 'like', "%{$this->search}%");
                });
            });
        }



       if ($authUser) {
    $authId = $authUser->id;

    // 1. الربط (Joins) - ممتاز كما هو
    $query->leftJoin('follows', function ($join) use ($authId) {
        $join->on('follows.followed_id', '=', 'shares.user_id')
             ->where('follows.follower_id', '=', $authId);
    })
    ->leftJoin('user_interactions', function ($join) use ($authId) {
        $join->on('user_interactions.target_user_id', '=', 'shares.user_id')
             ->where('user_interactions.user_id', '=', $authId);
    });

    // 2. استبعاد المحظورين (نتركها كما هي لكن نضع شرط empty لضمان الأداء)
    $blockedIds = DB::table('blocks')
        ->where('blocker_id', $authId)->pluck('blocked_id')
        ->merge(DB::table('blocks')->where('blocked_id', $authId)->pluck('blocker_id'))
        ->unique()->toArray();

    if (!empty($blockedIds)) {
        $query->whereNotIn('shares.user_id', $blockedIds); // استخدمنا shares.user_id لضمان الدقة
    }

    // 3. جلب المشاهدات للترتيب وليس للاستبعاد (أفضل للأداء)
    $seenShareIds = DB::table('post_views')
        ->where('user_id', $authId)
        ->where('created_at', '>', now()->subDay())
        ->pluck('share_id')->filter()->toArray();

    $seenSharesString = !empty($seenShareIds) ? implode(',', $seenShareIds) : '0';

    // 4. الخصوصية (محسنة باستخدام الـ Join)
    $query->where(function ($q) use ($authId) {
        $q->where('users.is_private', false)
          ->orWhere('users.id', $authId)
          ->orWhereNotNull('follows.id');
    });

    $seed = date('YmdH');

    // 5. الخوارزمية الهجينة المتكاملة
    $query->orderByRaw("
        -- أ. منشوراتي الشخصية للقاع
        CASE WHEN shares.user_id = $authId THEN 1 ELSE 0 END ASC,

        -- ب. أولوية من تتابعهم
        CASE WHEN follows.id IS NOT NULL THEN 0 ELSE 1 END ASC,

        -- ج. دفع المحتوى غير المشاهد للأعلى
        CASE WHEN shares.id IN ($seenSharesString) THEN 1 ELSE 0 END ASC,

        -- د. التوقيت (الأحدث أولاً)
        shares.created_at DESC,

        -- هـ. التفاعل (Score) لترجيح المنشورات المهمة
        COALESCE(user_interactions.score, 0) DESC,

        -- و. العشوائية لكسر الملل
        RAND($seed) DESC
    ");
} else {
    $query->where('users.is_private', false)
          ->orderBy('shares.created_at', 'desc');
}

// تنفيذ الاستعلام
$shares = $query->select('shares.*')
    ->with(['user', 'post.user', 'post.likes', 'post.shares', 'post.images']) // أضفنا images لو كانت مطلوبة
    ->take($this->limit)
    ->get();

        // حساب هل يوجد المزيد (بطريقة بسيطة)
        $hasMore = $shares->count() >= $this->limit;

        return view('livewire.share-list', [
            'shares' => $shares,
            'hasMore' => $hasMore,
            'showFull' => $this->showFull,
        ]);
    }



    // داخل App/Livewire/ShareList.php

public function toggleLike($id, $type = 'post')
{
    $user = auth()->user();
    if (!$user) return redirect()->route('login');

    // 1. تحديد الموديل (Post أو Comment)
    $model = ($type === 'post') 
        ? \App\Models\Post::findOrFail($id) 
        : \App\Models\Comment::findOrFail($id);

    $like = $model->likes()->where('user_id', $user->id)->first();

    if ($like) {
        $like->delete();
    } else {
        $model->likes()->create(['user_id' => $user->id]);

        // 2. تسجيل تفاعل المستخدم (الخوارزمية التي بنيناها)
        if ($model->user_id !== $user->id) {
            $points = ($type === 'post') ? 2 : 1;
            \App\Models\UserInteraction::recordInteraction($user->id, $model->user_id, $points);

            // 3. إرسال الإشعارات بناءً على النوع
            if ($type === "post") {
                $model->user->notify(new \App\Notifications\PostLikedNotification($user, $model));
            } else {
                $isReply = !is_null($model->parent_id);
                if ($isReply) {
                    $model->user->notify(new \App\Notifications\ReplyLikeNotification($user, $model));
                } else {
                    $model->user->notify(new \App\Notifications\CommentLikedNotification($user, $model));
                }
            }
        }
    }
    // Livewire سيقوم بتحديث الـ UI تلقائياً الآن
}
   
}
