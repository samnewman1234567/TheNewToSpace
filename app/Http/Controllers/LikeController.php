<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\UserInteraction;
use App\Notifications\CommentLikedNotification;
use App\Notifications\PostLikedNotification;
use App\Notifications\ReplyLikeNotification;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cache;
use function PHPSTORM_META\type;

class LikeController extends Controller
{
   public function toggleLike(Request $request, $type, $id)
{
    $user = auth()->user();

    // 1. تحديد الموديل (منشور أو تعليق)
    if ($type === 'post') {
        $model = Post::findOrFail($id);
    } elseif ($type === 'comment') {
        $model = Comment::findOrFail($id);
    } else {
        return response()->json(['error' => 'Invalid type'], 400);
    }

    $like = $model->likes()->where('user_id', $user->id)->first();

    if ($like) {
        $like->delete();
        $liked = false;
    } else {
        $model->likes()->create(['user_id' => $user->id]);
        $liked = true;

        // 2. تسجيل التفاعل وإرسال الإشعارات (فقط في حالة إضافة لايك جديد)
        if ($model->user_id !== $user->id) {
            
            // تسجيل نقاط التفاعل
            $points = ($type === 'post') ? 2 : 1;
            UserInteraction::recordInteraction($user->id, $model->user_id, $points);

            // إرسال الإشعارات
            if ($type === "post") {
                $model->user->notify(new PostLikedNotification($user, $model));
            } elseif ($type === "comment") {
                $isReply = !is_null($model->parent_id);
                if ($isReply) {
                    $model->user->notify(new ReplyLikeNotification($user, $model));
                } else {
                    $model->user->notify(new CommentLikedNotification($user, $model));
                }
            }
        }
    }

    // 3. إدارة الكاش (خارج بلوك الـ if/else لضمان المسح عند الإضافة أو الحذف)
    if ($type === 'post') {
        // مسح كاش قائمة المعجبين بالمنشور (Modal)
        Cache::forget("post_likers_" . $id);
        
        // مسح كاش عدادات صاحب المنشور (الذي خزنّاه في البروفايل)
        // ✅ نستخدم $model->user_id لأن $model هو المنشور في هذه الحالة
        Cache::forget("user_profile_counts_" . $model->user_id);
    }

    return response()->json([
        'liked' => $liked,
        'count' => $model->likes()->count()
    ]);
}


}
