<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Share;
use App\Models\User;
use App\Models\UserInteraction;
use App\Notifications\FollowedShareNotification;
use App\Notifications\PostSharedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ShareController extends Controller
{
    public function toggleShare($postId)
{
    $post = Post::findOrFail($postId);
    $user = auth()->user();
    $userId = $user->id; // تعريف المتغير لتجنب الأخطاء

    $share = Share::where('user_id', $userId)->where('post_id', $postId)->first();

    if ($share) {
        $share->delete();
        $status = 'unshared';
    } else {
        $share = Share::create([
            'user_id' => $userId,
            'post_id' => $postId,
        ]);

        // 1. تسجيل التفاعل (نقاط أعلى للمشاركة)
        if($post->user_id !== $userId) {
            UserInteraction::recordInteraction($userId, $post->user_id, 5);
        }

        // 2. إرسال الإشعارات
        if($post->user_id !== $userId) {
            $post->user->notify(new PostSharedNotification($user, $post));
        }

        // 3. إشعار المتابعين المشتركين (تحسين الأداء باستخدام IDs)
        $this->notifyMutualFollowers($user, $post, $share);

        $status = 'shared';
    }

    // --- ✅ إدارة الكاش: يجب أن تتم هنا لتعمل مع الـ AJAX والـ Redirect ---
    
    // إبطال كاش بروفايل المستخدم (تبويب المشاركات والكل)
    Cache::forget("user_profile_{$userId}_tab_shares");
    Cache::forget("user_profile_{$userId}_tab_all");

    // إبطال كاش قائمة الأشخاص الذين شاركوا هذا المنشور (Modal)
    Cache::forget("post_sharers_" . $postId);


    // 1. نمسح كاش عدادات صاحب المنشور الأصلي (لأن إجمالي مشاركات منشوراته تغير)
   Cache::forget("user_profile_counts_" . $post->user_id);

// 2. نمسح كاش عدادات الشخص الذي قام بالمشاركة (لأن عدد منشوراته/مشاركاته في البروفايل تغير)
   Cache::forget("user_profile_counts_" . auth()->id());

    // -----------------------------------------------------------

    if (request()->ajax()) {
        return response()->json([
            'status' => $status,
            'share_count' => $post->shares()->count(),
        ]);
    }

    return back();
}

/**
 * دالة مساعدة لإرسال إشعارات المتابعين المشتركين لتنظيف الكود الأساسي
 */
private function notifyMutualFollowers($sharer, $post, $share)
{
    $postAuthor = $post->user;
    
    // جلب الـ IDs مباشرة من الكاش أو القاعدة لسرعة الأداء
    $followersOfSharer = $sharer->followersUsers()->pluck('users.id')->toArray();
    $followersOfAuthor = $postAuthor->followersUsers()->pluck('users.id')->toArray();
    
    $mutualFollowerIds = array_intersect($followersOfSharer, $followersOfAuthor);

    if(!empty($mutualFollowerIds)) {
        // نستخدم chunk إذا كان العدد كبيراً جداً لتجنب استهلاك الذاكرة
        User::whereIn('id', $mutualFollowerIds)->chunk(100, function($users) use ($sharer, $postAuthor, $share) {
            foreach($users as $follower){
                if($follower->id === $sharer->id || $follower->id === $postAuthor->id) continue;
                $follower->notify(new FollowedShareNotification($share));
            }
        });
    }
}


    public function sharesPage(Post $post)
    {
        return view('Posts.shares', compact('post'));
    }
  






}
