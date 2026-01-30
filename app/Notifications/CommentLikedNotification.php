<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommentLikedNotification extends Notification
{
    use Queueable;


    protected $liker;
    protected $comment;


    public function __construct($liker, $comment)
    {
        $this->liker = $liker;
        $this->comment = $comment;
    }




    public function via($notifiable)
    {
        return ['database'];
    }





    public function toDatabase($notifiable)
{
    $likerName = $this->liker->name ?? 'Someone';
    
    // بفضل الـ Accessor، هذا المتغير سيحتوي الآن على المسار الصحيح:
    // إما storage/avatars/image.jpg أو storage/avatars/Default_pfp.svg.png
    $likerImage = $this->liker->profile_image_url;

    return [
        'type' => 'comment_like',
        'liker_id' => $this->liker->id,
        'liker_name' => $likerName,
        'liker_username' => $this->liker->username,
        'liker_image' => $likerImage, // سيخزن الرابط كاملاً في قاعدة البيانات
        'comment_id' => $this->comment->id,
        'comment_excerpt' => str()->limit($this->comment->comment_en ?? '', 50),
        'message' => "{$likerName} liked your comment",
        'url' => route('posttt.show', $this->comment->post->slug) . '#comment-' . $this->comment->id,
        'created_at' => now(),
    ];
}
 





    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
