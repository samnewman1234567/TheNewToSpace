<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Share;

class FollowedShareNotification extends Notification
{
    use Queueable;

    public $share;
    public $sharer;
    public $postAuthor;

    public function __construct(Share $share)
    {
        $this->share = $share;

        // المستخدم الذي قام بالمشاركة
        $this->sharer = $share->user;

        // صاحب المنشور الأصلي
        $this->postAuthor = $share->post->user;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $sharerrName = $this->sharer->username ?? 'Someone';
        $postAuthorrName = $this->postAuthor->username ?? 'Someone';
        $sharerrImage = $this->sharer->profile_image_url;
            

        return [
            'type' => 'followed_share',

            'share_id' => $this->share->id,
            'post_id' => $this->share->post->id,

            'sharer_id' => $this->sharer->id,
            'sharer_username' => $sharerrName,
            'sharer_image' => $sharerrImage,

            'post_author_id' => $this->postAuthor->id,
            'post_author_name' => $postAuthorrName,

            'url' => route('posttt.show', $this->share->post->slug),
            'message' => "{$sharerrName} shared {$postAuthorrName}'s post",
        ];
    }

    public function toArray($notifiable)
    {
        return [];
    }
}