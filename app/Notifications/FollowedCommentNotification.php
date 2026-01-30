<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FollowedCommentNotification extends Notification
{
    use Queueable;

   
    public $comment;
    public $commenter;
    public $postAuthor;


    public function __construct(Comment $comment)
    {
        $this->comment = $comment;

        // الشخض الذي كتب التعليق
        $this->commenter = $comment->user;  

        // صاحب المنشور
        $this->postAuthor = $comment->post->user;
    }

    





    public function via($notifiable)
    {
        return ['database'];
    }

    





    public function toDatabase($notifiable)
    {
        $commenterName = $this->commenter->name ?? 'Someone';
        $postAuthorName = $this->postAuthor->username ?? 'Someone';
        $commenterImage = $this->commenter->profile_image_url;
            


        return [
            'type' => 'followed_comment',
            'comment_id' => $this->comment->id,
            'post_id' => $this->comment->post->id,
            'commenter_id' => $this->commenter->id,
            'commenter_username' => $this->commenter->username,
            'commenter_name' => $this->commenter->name,
            'commenter_image' => $commenterImage,
            'post_author_id' => $this->postAuthor->id,
            'post_author_name' => $this->postAuthor->username,
            'url' => route('posttt.show', $this->comment->post->slug),
            'message' => "{$commenterName} commented on {$postAuthorName}'s post",
        ];
    }

    





    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
