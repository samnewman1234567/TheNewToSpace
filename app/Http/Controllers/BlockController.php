<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cache;
use function Pest\Laravel\json;

class BlockController extends Controller
{
    // انشاء او الغاء الحظر

    public function toggleBlock($userId)
    {

        $user = auth()->user();


        //لا يمكن حظر نفسك

        if ($user->id === $userId) {
            return response()->json(['error' => 'لا يمكنك حظر نفسك'], 400);
        }


        // تحقق هل المستخدم محظور مسبقا ؟

        $existing = Block::where('blocker_id', $user->id)
            ->where('blocked_id', $userId)
            ->first();

        if ($existing) {
            // اذا كان محظور الغي الحظر
            $existing->delete();

            // ✅ إبطال الكاش عند إلغاء الحظر
          Cache::forget('blocked_ids_' . $user->id);
          Cache::forget('blocked_ids_' . $userId);
          Cache::forget('blocked_users_full_' . $user->id); // كاش قائمة المحظورين بالصور والأسماء

            return response()->json(['message' => 'Unblock successfully']);
        }


        // انشاء حظر جديد
        Block::create([
            'blocker_id' => $user->id,
            'blocked_id' => $userId,

        ]);

        $user->unfollow($userId);
        User::find($userId)?->unfollow($user->id);


        // ✅ إبطال كاش المحظورين (لأن القائمة زادت شخصاً)
       Cache::forget('blocked_ids_' . $user->id);
       Cache::forget('blocked_ids_' . $userId);
       Cache::forget('blocked_users_full_' . $user->id);

    // ✅ إبطال كاش المقترحين (لأن العلاقة انقطعت تماماً)
       Cache::forget('recommended_users_' . $user->id);
       Cache::forget('recommended_users_' . $userId);

        return response()->json(['message' => 'Block successfully' , 'redirect_url' => route('errors.blocked')]);
    }



    // Blocked-users list

    public function index()
    {
        $authUser = auth()->user();

        // users who blocked them

        $blockedUsers = $authUser->blockedUsers()->get();

        return view("Users.blocked", compact("blockedUsers"));
    }

    // Unblock

    public function unblock($id)
    {
        $authUser = auth()->user();

        Block::where('blocker_id', $authUser->id)
            ->where('blocked_id', $id)
            ->delete();

        return redirect()->route('blocked.index')->with('success', 'User unblocked successfully.');
    }
}
