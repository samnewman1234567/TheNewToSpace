<?php

namespace App\Notifications;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPostNotification extends Notification
{
    use Queueable;


    public $post;
    public $author;


   
    public function __construct(Post $post)
    {
        $this->post = $post;
        $this->author = $post->user;
    }

   


    public function via($notifiable)
    {
        return ['database'];
    }

    




    public function toDatabase($notifiable)
    {
        $authorName = $this->author->name ?? 'Someone';
        $authorImage = $this->author->profile_image_url;
           
        return [
            'type' => 'new_post',
            'post_id' => $this->post->id,
            'post_title' => $this->post->title_en ?? 'New post',
            'author_id' => $this->author->id,
            'author_username' => $this->author->username,
            'author_name' => $this->author->name,
            'author_image' => $authorImage ?? null,
            'url' => route('posttt.show', $this->post->slug),
            'message' => "{$authorName} published a new post",



        ];
    }

    





    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
