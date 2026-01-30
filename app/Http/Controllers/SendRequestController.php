<?php

namespace App\Http\Controllers;

use App\Models\FollowRequest;
use App\Models\User;
use Illuminate\Http\Request;

class SendRequestController extends Controller
{
    public function sendRequest($id)
    {
        $receiver = User::findOrFail($id);

        // لو المستخدم بيحاول يرسل لنفسه
        if ($receiver->id == auth()->id()) {
            return response()->json(['error' => 'لا يمكنك إرسال طلب لنفسك'], 400);
        }

        // لو الحساب مش Private → اعمل متابعة مباشرة
        if (!$receiver->is_private) {
            auth()->user()->follow($receiver->id);
            return response()->json([
                'status' => 'followed',
                'followers_count' => $receiver->followers()->count()
            ]);
        }

        // لو الحساب Private → أرسل طلب فقط
        $exists = FollowRequest::where('sender_id', auth()->id())
            ->where('receiver_id', $receiver->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'تم إرسال الطلب بالفعل'], 200);
        }

        FollowRequest::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $receiver->id,
            'status' => 'pending'
        ]);

        return response()->json(['status' => 'requested']);
    }
}
