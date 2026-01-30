<?php

namespace App\Notifications;

use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommentNotification extends Notification implements ShouldQueue
{
    use Queueable;


    protected $commenter;
    protected $post;



    public function __construct(User $commenter, Post $post)
    {
        $this->commenter = $commenter;
        $this->post = $post;
    }



    public function via($notifiable)
    {
        return ['database'];
    }




    public function toDatabase($notifiable)
{
    $commenterName = $this->commenter->name ?? 'Someone';
    
    // بفضل الـ Accessor الذي عدلناه، سيجلب الرابط الجديد من storage/avatars
    // أو الصورة الافتراضية تلقائياً إذا لم يجد صورة
    $commenterImage = $this->commenter->profile_image_url;

    return [
        'type' => 'comment',
        'message' => "{$commenterName} commented on your post",
        'commenter_id' => $this->commenter->id,
        'commenter_username' => $this->commenter->username,
        'commenter_name' => $commenterName,
        'commenter_image' => $commenterImage, 
        'post_id' => $this->post->id,
        'url' => route('posttt.show', $this->post->slug),
    ];
}
    

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
