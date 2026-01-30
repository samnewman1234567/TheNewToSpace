<?php

namespace App\Http\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class PostSharers extends Component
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

        // 1. استخدام الكاش لجلب المشاركين (فقط إذا لم يكن هناك بحث)
        if(!$this->search) {
            $sharesCollection = Cache::remember("post_sharers_{$post->id}", now()->addMinutes(10), function () use ($post) {
                return $post->shares()->with(['user' => function ($q) {
                    $q->select('id', 'name' , 'username' , 'profile_image');
                }])->get();
            });

            // 2. فلترة المحظورين برمجياً من الكولكشن المخزن في الذاكرة
            $blockedIds = $authUser ? $authUser->getCachedBlockedIds() : [];
            $authId = $authUser ? $authUser->id : null;

            $shares = $sharesCollection->filter(function ($share) use ($blockedIds, $authId) {
                // استبعاد نفسي واستبعاد المحظورين من القائمة المأخوذة من الكاش
                return $share->user_id !== $authId && !in_array($share->user_id, $blockedIds);
            })->take($this->limit);

        } else {
            // 3. في حالة البحث: نستخدم قاعدة البيانات مباشرة
            $query = $post->shares()->with(['user' => function ($q) {
                $q->select('id', 'name' , 'username' , 'profile_image');
            }]);

            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('username', 'like', '%' . $this->search . '%');
            });

            if($authUser) {
                $blockedIds = $authUser->getCachedBlockedIds();
                $query->whereNotIn('user_id', $blockedIds);
            }

            $shares = $query->take($this->limit)->get();
        }
       
        $hasMore = $shares->count() >= $this->limit;

        return view('livewire.post-sharers', [
            'shares' => $shares,
            'hasMore' => $hasMore
        ]);
    }
}
