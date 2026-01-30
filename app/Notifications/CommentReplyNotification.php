<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommentReplyNotification extends Notification
{
    use Queueable;


    protected $replier;
    protected $comment;

   
    public function __construct($replier , $comment)
    {
        $this->replier = $replier;
        $this->comment = $comment;
    }



    
    public function via($notifiable)
    {
        return ['database'];
    }



    
    public function toDatabase($notifiable)
    {
        $replierName = $this->replier->name ?? 'Someone';
        $replierImage = $this->replier->profile_image_url;
            
        
        return [
            'type' => 'reply',
            'replier_id' => $this->replier->id,
            'replier_username' => $this->replier->username,
            'replier_name' => $this->replier->name,
            'replier_image' => $replierImage,
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post_id,
            'url' => route('posttt.show', $this->comment->post->slug) . '#comment-' . $this->comment->id,
            'message' => "{$replierName} replied on your comment",

        ];
    }



    
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
