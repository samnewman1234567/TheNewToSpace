<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;

class SavedPosts extends Component
{

    public $userId;
    public $limit = 20;

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function loadMore()
    {
        $this->limit += 20;
    }


      public $showFull = false; // الحالة الافتراضية: النص مقصوص

    public function showFullContent()
{
    $this->showFull = true; // عند الضغط، اجعل الحالة "عرض كامل"
}

    public function toggleLike($postId)
    {
        $post = \App\Models\Post::findOrFail($postId);
        $user = auth()->user();
        
        $like = $post->likes()->where('user_id', $user->id)->first();
        if ($like) {
            $like->delete();
        } else {
            $post->likes()->create(['user_id' => $user->id]);
            // إرسال إشعار لصاحب المنشور إذا لم يكن هو نفسه
            if ($post->user_id !== $user->id) {
                $post->user->notify(new \App\Notifications\PostLikedNotification($user, $post));
            }
        }
    }

    public function render()
    {


      
        // جلب المستخدم صاحب هذه المحفوظات
        $user = User::findOrFail($this->userId);

        // جلب المنشورات التي حفظها هذا المستخدم تحديداً
        $savedPosts = $user->savedPosts()
            ->with(['user', 'images', 'likes', 'shares'])
            ->withCount(['likes', 'shares'])
            ->orderByDesc("saves.created_at")
            ->take($this->limit)
            ->get();

        $hasMore = $savedPosts->count() >= $this->limit;

        return view('livewire.saved-posts', [
            'savedPosts' => $savedPosts,
            'hasMore' => $hasMore,
            'showFull' => $this->showFull
        ]);
      

    }
}
