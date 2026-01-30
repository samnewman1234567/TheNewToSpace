<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{

    public function markAsRead($id)
    {
        $notification = DatabaseNotification::findOrFail($id);

        // تأكد أن الإشعار يخص المستخدم الحالي
        if ($notification->notifiable_id !== auth()->id()) {
            abort(403);
        }

        // علّمه كمقروء
        $notification->markAsRead();

        // إذا الإشعار يحتوي على رابط، وجه المستخدم إليه
        if (!empty($notification->data['url'])) {
            return redirect($notification->data['url']);
        }

        // إذا ما في رابط، رجعه إلى صفحة الإشعارات الخاصة به
        return redirect()->route('follow.requests.index', auth()->user()->id);
    }



    // delete the notification

    public function destroy(Request $request, $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();


        if ($request->wantsJson() || $request->ajax()) {

            return response()->json(['success' => true], 200);
        }

        return back()->with('success', 'Notification deleted successfully.');
    }




    // Clear all notifications

    public function clearAll(Request $request)
    {
        auth()->user()->notifications()->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications deleted successfully.');
    }







    // Get the latest notifications

    public function latest()
    {
        $notifications = auth()->user()
            ->unreadNotifications() // فقط غير المقروءة
            ->orderBy('created_at', 'desc')
            ->take(5) // مثلاً آخر 5 إشعارات
            ->simplePaginate(5);

        return response()->json($notifications);
    }
}
