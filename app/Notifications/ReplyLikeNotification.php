<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReplyLikeNotification extends Notification
{
    use Queueable;


    protected $liker;
    protected $reply;



    public function __construct($liker, $reply)
    {
        $this->liker = $liker;
        $this->reply = $reply;
    }





    public function via($notifiable)
    {
        return ['database'];
    }





    public function toDatabase($notifiable)
    {

        $likerName = $this->liker->name ?? 'Someone';
        $likerImage = $this->liker->profile_image_url;
            

        return [
            'type' => 'reply_like',
            'liker_id' => $this->liker->id,
            'liker_username' => $this->liker->username,
            'liker_name' => $this->liker->name,
            'liker_image' => $likerImage,
            'reply_id' => $this->reply->id,
            'post_id' => $this->reply->post_id,
            'url' => route('posttt.show', $this->reply->post->slug) . '#comment-' . $this->reply->id,
            'message' => "{$likerName} liked your reply",


        ];
    }





    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
