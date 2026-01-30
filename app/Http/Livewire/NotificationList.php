<?php

namespace App\Http\Livewire;

use App\Models\FollowRequest;
use Livewire\Component;

class NotificationList extends Component
{


    public $limitNotifications = 5;
public $limitRequests = 5;

// هذه الدالة ستجعل التمرير يعمل بسلاسة
public function loadMoreNotifications()
{
    $this->limitNotifications += 5;
}

public function loadMoreRequests()
{
    $this->limitRequests += 5;
}

public function render()
{
    $user = auth()->user();

    

    // جلب طلبات المتابعة
    $followRequests = FollowRequest::where('receiver_id', $user->id)
        ->where('status', 'pending')
        ->with('sender')
        ->latest()
        ->take($this->limitRequests)
        ->get();

    // جلب الإشعارات
    $notifications = $user->notifications()
        ->latest()
        ->take($this->limitNotifications)
        ->get();

        // يوضع في كود صفحة الإشعارات الرئيسية
    auth()->user()->unreadNotifications->markAsRead();

    return view('livewire.notification-list', [
        'requests' => $followRequests,
        'notifications' => $notifications,
        'hasMoreNotifications' => $user->notifications()->count() > $this->limitNotifications,
        'hasMoreRequests' => FollowRequest::where('receiver_id', $user->id)
                             ->where('status', 'pending')->count() > $this->limitRequests,
                             'user' => $user
    ]);
}

}