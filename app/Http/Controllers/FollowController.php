<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\FollowRequest;
use App\Models\User;
use App\Notifications\FollowNotification;
use App\Notifications\FollowRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class FollowController extends Controller
{






    public function store($id)
    {
        $authUser = auth()->user();
        $user = User::findOrFail($id);
        if ($authUser->id === $user->id) {
            return response()->json(['error' => 'You cannot follow yourself'], 400);
        }


        // تحقق اذا كان الحساب خاص ام عام
        if ($user->is_private) {

            // تحقق من طلب سابق
            $exists = FollowRequest::where('sender_id', $authUser->id)
                ->where('receiver_id', $user->id)
                ->where('status', 'pending')
                ->exists();

            if ($exists) {
                return response()->json(['message' => 'Request already sent'], 400);
            }

            FollowRequest::create([
                'sender_id'   => $authUser->id,
                'receiver_id' => $user->id,
                'status'      => 'pending',
            ]);

            // ارسال اشعار طلب متابعة
            $user->notify(new FollowRequestNotification($authUser));

            return response()->json(['status' => 'request_sent']);
        }

        // الحساب عام
        $authUser->follow($user->id);


        // ارسال اشعار للمستخدم النتابع

        $user->notify(new FollowNotification($authUser));

        // ✅ إبطال كاش قائمة "المتابَعون" للشخص الذي ضغط الزر (أنا)
        Cache::forget('following_list_' . $authUser->id);

        // ✅ إبطال كاش قائمة "المتابِعين" للشخص الذي تمت متابعته (الطرف الآخر)
        Cache::forget('followers_list_' . $user->id);

        Cache::forget('recommended_users_' . $authUser->id);
        Cache::forget('recommended_users_' . $user->id);

        // 1. نمسح كاش الشخص الذي تابعتُه (لأن عدد متابعيه Followers زاد)
       Cache::forget("user_profile_counts_" . $user->id);

// 2. نمسح كاشي أنا (لأن عدد الذين أتابعهم Following زاد)
      Cache::forget("user_profile_counts_" . auth()->id());

        return response()->json([
            'status' => 'followed',
            'isFollowing' => true,
            'followers_count' => $user->followers()->count()
        ]);
    }






    public function destroy($id)
    {
        $authUser = auth()->user();
        $user = User::findOrFail($id);
        $authUser->unfollow($user->id);

        // ✅ مسح الكاش لكي تظهر القوائم محدثة فوراً
        Cache::forget('following_list_' . $authUser->id);
        Cache::forget('followers_list_' . $user->id);

         Cache::forget('recommended_users_' . $authUser->id);
         Cache::forget('recommended_users_' . $user->id);

        return response()->json([
            'status' => 'unfollowed',
            'isFollowing' => false,
            'followers_count' => $user->followers()->count()
        ]);
    }





}


































  
