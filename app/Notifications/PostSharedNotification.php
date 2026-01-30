<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PostSharedNotification extends Notification
{
    use Queueable;

    protected $sharer;
    protected $post;


    public function __construct($sharer, $post)
    {
        $this->sharer = $sharer;
        $this->post = $post;
    }




    public function via($notifiable)
    {
        return ['database'];
    }





    public function toDatabase($notifiable)
    {
        $sharerName = $this->sharer->name ?? 'Someone';
        $sharerImage = $this->sharer->profile_image_url;
            

        return [
            'type' => 'share',
            'sharer_id' => $this->sharer->id,
            'sharer_username' => $this->sharer->username,
            'sharer_name' => $this->sharer->name,
            'sharer_image' => $sharerImage,
            'post_id' => $this->post->id,
            'url' => route('posttt.show', $this->post->slug),
            'message' => "{$sharerName} shared your post",

        ];
    }





    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
