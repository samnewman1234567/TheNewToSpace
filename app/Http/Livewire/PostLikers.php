<?php

namespace App\Http\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class PostLikers extends Component
{
    public $postId;
    public $search = '';
    public $limit = 20;

    public function mount($postId)
    {
        $this->postId = $postId;
    }

    public function updatedSearch()
    {
        $this->limit = 20;
    }

    public function loadMore()
    {
        $this->limit += 20;
    }

    public function render()
    {
        $post = Post::findOrFail($this->postId);
        $authUser = auth()->user();

        // 1. استخدام الكاش لجلب المعجبين (بدون بحث)
        if(!$this->search) {
            $likesCollection = Cache::remember("post_likers_{$post->id}", now()->addMinutes(10), function () use ($post) {
                return $post->likes()->with(['user' => function ($q) {
                    $q->select('id', 'name' , 'username', 'profile_image');
                }])->get();
            });

            $blockedIds = $authUser ? $authUser->getCachedBlockedIds() : [];
            $authId = $authUser ? $authUser->id : null;

            $likes = $likesCollection->filter(function ($like) use ($blockedIds , $authId) {
                return $like->user_id !== $authId && !in_array($like->user_id, $blockedIds);
            })->take($this->limit);

        } else {
            // 3. في حالة البحث: نستخدم قاعدة البيانات مباشرة
            $query = $post->likes()->with(['user' => function($q) {
                $q->select('id', 'name' , 'username' , 'profile_image');
            }]);

            $query->whereHas('user', function ($q) {
                $q->where('name' , 'like' , '%' . $this->search . '%')
                  ->orWhere('username' , 'like' , '%' . $this->search . '%');
            });

            if($authUser) {
                $blockedIds = $authUser->getCachedBlockedIds();
                $query->whereNotIn('user_id', $blockedIds);
            }

            $likes = $query->take($this->limit)->get();
        }
        
        $hasMore = $likes->count() >= $this->limit;

        return view('livewire.post-likers', [
            'likes' => $likes,
            'hasMore' => $hasMore
        ]);
    }
}
