<?php

namespace App\Http\Controllers;

use App\Models\FollowRequest;
use App\Models\User;
use App\Notifications\FollowRequestAcceptedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class FollowRequestsController extends Controller
{
    // عرض الطلبات
    public function index(Request $request, User $user)
    {

        if ($user->id !== auth()->id()) {
            abort(403);
        }

        // $requests = FollowRequest::where('receiver_id', $user->id)
        //     ->where('status', 'pending')
        //     ->with('sender')
        //     ->latest()
        //     ->simplePaginate(5, ['*'], 'requests_page');


        //     // إشعارات النظام (الإعجابات، التعليقات، إلخ)

        //     $notifications = $user->notifications()->latest()->simplePaginate(5, ['*'], 'notifications_page');

        //     if($request->ajax()){
        //         if($request->has('requests_page')) {
        //             return view('follow_requests.partials.requests_list', compact('requests'))->render();
        //         }
        //         if($request->has('notifications_page')) {
        //             return view('notifications.partials.items', compact('notifications'))->render();
        //         }
        //     }

        return View('follow_requests.index', compact('user'));
    }



    



    // قبول الطلب
    public function accept($id)
    {
        $request = FollowRequest::findOrFail($id);

        if ($request->receiver_id != auth()->id()) {
            abort(403);
        }

        if ($request->status !== 'pending') {
            return redirect()->back()->with('error', 'هذا الطلب تم التعامل معه بالفعل');
        }

        // تحديث الحالة
        $request->update(["status" => "accepted"]);

        // جعل المرسل يتابع المستقبل
        $request->sender->follow($request->receiver_id);

        Cache::forget('recommended_users_' . auth()->user());
        Cache::forget('recommended_users_' . $request->sender_id);

         // ✅ إرسال إشعار للمرسل (صاحب الطلب)
        $receiver = auth()->user(); // المستخدم اللي قبل الطلب
        $sender = $request->sender; // المستخدم اللي أرسل الطلب

        $sender->notify(new FollowRequestAcceptedNotification($receiver));

        return redirect()->back()->with('success', 'تم قبول الطلب بنجاح!');
    }







    // رفض الطلب
    public function reject($id)
    {
        $request = FollowRequest::findOrFail($id);

        if ($request->receiver_id != auth()->id()) {
            abort(403);
        }

        if ($request->status !== 'pending') {
            return redirect()->back()->with('error', 'هذا الطلب تم التعامل معه بالفعل');
        }

        $request->update(['status' => 'rejected']);

        
        return redirect()->back()->with('success', 'تم رفض الطلب بنجاح!');
    }






    // الغاء الطلب

    public function cancelRequest($id)
    {

        $request = FollowRequest::where('sender_id', auth()->id())
            ->where('receiver_id', $id)
            ->where('status', 'pending')
            ->firstOrFail();

        $request->delete();

        Cache::forget('recommended_users_' . auth()->id());
    
        return response()->json(['status' => 'request_cancelled']);
    }







    


    public function sendRequest($id)
    {
        $authUser = auth()->user();
        $user = User::findOrFail($id);

        // لو المستخدم بيحاول يطلب نفسه
        if ($authUser->id === $user->id) {
            return response()->json(['message' => 'You cannot follow yourself'], 400);
        }

        // لو فيه طلب سابق
        $existingRequest = FollowRequest::where('sender_id', $authUser->id)
            ->where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return response()->json(['message' => 'Request already sent'], 400);
        }

        // إنشاء الطلب الجديد
        FollowRequest::create([
            'sender_id' => $authUser->id,
            'receiver_id' => $user->id,
            'status' => 'pending',
        ]);

        Cache::forget('recommended_users_' . $authUser->id);

        return response()->json(['status' => 'requested']);
    }
}
