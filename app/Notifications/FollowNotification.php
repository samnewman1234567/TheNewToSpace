<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class FollowNotification extends Notification
{
    use Queueable;


    protected $follower;

    public function __construct(User $follower)
    {
        $this->follower = $follower;
    }



    public function via($notifiable)
    {
        return ['database'];
    }



    public function toDatabase($notifiable)
    {

        $followerName = $this->follower->name ?? 'Someone';
        // استخدم profile_image_url مباشرة، مع fallback
        $followerImage = $this->follower->profile_image_url;


        return [

            'type' => 'follow',
            'follower_id' => $this->follower->id,
            'follower_username' => $this->follower->username,
            'follower_name' => $this->follower->name,
            'follower_avatar' => $this->follower->avatar ?? null,
            'follower_image' => $followerImage,
            'url' => route('profile.show', $this->follower->username),
            'message' => "{$followerName} started follow you",

        ];
    }



    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
