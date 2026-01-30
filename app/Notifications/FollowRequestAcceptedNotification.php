<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FollowRequestAcceptedNotification extends Notification
{
    use Queueable;

    

    protected $receiver;
    


    public function __construct($receiver)
    {
        $this->receiver = $receiver;
    }





    public function via($notifiable)
    {
        return ['database'];
    }

    
    



    public function toDatabase($notifiable)
    {
        $receiverName = $this->receiver->name ?? 'Someone';
        $receiverImage = $this->receiver->profile_image_url;
            

        return [
            'type' => 'follow_request_accepted',
            'receiver_id' => $this->receiver->id,
            'receiver_username' => $this->receiver->username,
            'receiver_name' => $this->receiver->name,
            'receiver_image' => $receiverImage,
            'message' => "{$receiverName} accepted your follow request",
            'url' => route('profile.show', $this->receiver->username),
        ];
    }




   
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
