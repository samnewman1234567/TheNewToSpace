<?php

namespace App\Http\Livewire;

use App\Models\Comment;
use App\Models\Post;
use Livewire\Component;

class PostComments extends Component
{
    public $postId;
    public $limit = 10;

    public function mount($postId)
    {
        $this->postId = $postId;
    }

    public function loadMore()
    {
        $this->limit += 10;
    }


    public function toggleCommentLike($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        $user = auth()->user();
        if (!$user) return redirect()->route('login');

        $like = $comment->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete();
        } else {
            $comment->likes()->create(['user_id' => $user->id]);
            // إرسال إشعار لصاحب التعليق
            if ($comment->user_id !== $user->id) {
                $comment->user->notify(new \App\Notifications\CommentLikedNotification($user, $comment));
            }
        }
    }

    public function render()
    {
       $post = \App\Models\Post::findOrFail($this->postId);
    $authUser = auth()->user();

    $query = $post->comments()
        ->whereNull('parent_id')
        ->with(['user', 'repliesLoop.user', 'likes'])
        ->latest();

    // --- منطق الحظر الذي كان في الـ Blade ---
    if ($authUser) {
        $blockedIds = $authUser->getCachedBlockedIds();
       
        if (!empty($blockedIds)) {
            $query->whereNotIn('user_id', $blockedIds);
        }
    }

    $comments = $query->take($this->limit)->get();
    $hasMore = $comments->count() >= $this->limit;

    return view('livewire.post-comments', [
        'comments' => $comments,
        'hasMore' => $hasMore,
        'post' => $post
    ]);

  }
}
