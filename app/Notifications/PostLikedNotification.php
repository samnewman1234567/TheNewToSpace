<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostLikedNotification extends Notification
{
    use Queueable;




    // User who liked
    public $liker;

    public $post;






    public function __construct($liker, $post)
    {
        $this->liker = $liker;
        $this->post = $post;
    }

    



    public function via($notifiable)
    {
        // فقط تخزين في قاعدة البيانات
        return ['database'];
    }

   



    public function toDatabase($notifiable)
    {
        $likerName = $this->liker->name ?? 'Someone';
        $likerImage = $this->liker->profile_image_url;
            

        return [
            'type' => 'like',
            'message' => "{$likerName} Liked your post",
            'liker_id' => $this->liker->id,
            'liker_username' => $this->liker->username,
            'liker_name' => $this->liker->name,
            'post_id' => $this->post->id,
            'liker_image' => $likerImage,
            'post_user_id' => $this->post->user_id,
            'url' => route('posttt.show', $this->post->slug),
            'created_at' => now(),
        ];
    }

   



    public function toArray($notifiable)
    {
        return $this->toDatabase($notifiable);
    }
}
