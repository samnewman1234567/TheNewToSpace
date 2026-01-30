<?php

namespace App\Http\Livewire;

use Livewire\Component;

class NotificationBell extends Component
{
    
  
    public function render()
    {
        // نتحقق فقط من وجود أي إشعار غير مقروء لظهور النقطة
        $hasUnread = auth()->user()->unreadNotifications()->exists();

        return view('livewire.notification-bell', [
            'hasUnread' => $hasUnread
        ]);
    }


}