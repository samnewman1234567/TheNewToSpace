<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FollowRequestNotification extends Notification
{
    use Queueable;


    protected $sender;


    public function __construct($sender)
    {
        $this->sender = $sender;
    }





    public function via($notifiable)
    {
        return ['database'];
    }




    public function toDatabase($notifiable)
    {
        $senderName = $this->sender->name ?? 'Someone';
        $senderImage = $this->sender->profile_image_url;
            

        return [

            'type' => 'follow_request',
            'sender_id' => $this->sender->id,
            'sender_username' => $this->sender->username,
            'sender_name' => $this->sender->name,
            'sender_image' => $senderImage,
            'message' => "{$senderName} sent you a follow request",
            'url' => route('profile.show', $this->sender->username),



        ];
    }





    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
