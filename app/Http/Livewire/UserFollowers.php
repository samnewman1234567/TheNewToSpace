<?php

namespace App\Http\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class UserFollowers extends Component
{
    public $userId;
    public $limit = 20;

    public $search = '';

    // followers or following
    public $type; 

    public function updatedSearch()
    {
        $this->limit = 20;
    }

    public function mount($userId, $type = 'followers')
    {
        $this->userId = $userId;
        $this->type = $type;
    }

    public function loadMore()
    {
        $this->limit += 20;
    }

    public function render()
    {
        $user = User::findOrFail($this->userId);
        $authUser = auth()->user();

        $cacheKey = ($this->type === 'following')
                    ? 'following_list_' . $user->id
                    : 'followers_list_' . $user->id;


        // 2. استخدام الكاش لجلب القائمة الكاملة (فقط إذا لم يكن هناك بحث)            
        if(!$this->search) {
            $usersCollection = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($user) {
                $relation = ($this->type === 'following') ? $user->followingUsers() : $user->followersUsers();
                return $relation->select('users.id', 'users.name', 'users.username', 'users.profile_image')->get();
            });

            // فلترة المحظورين برمجياً من الكولكشن (سريع جداً في الذاكرة)
            $blockedIds = $authUser ? $authUser->getCachedBlockedIds() : [];
            $authId = $authUser ? $authUser->id : null;

            $users = $usersCollection->filter(function($u) use ($blockedIds, $authId) {
                return $u->id !== $authId && !in_array($u->id, $blockedIds);
            })->take($this->limit);

        } else {
            // 3. في حالة البحث: نذهب لقاعدة البيانات مباشرة (لأن نتائج البحث متغيرة)
            $relation = ($this->type === 'following') ? $user->followingUsers() : $user->followersUsers();
            $query = $relation->select('users.id', 'users.name' , 'users.username', 'users.profile_image');

            $query->where(function($q) {
                $q->where('name', 'like' , '%' . $this->search . '%')
                  ->orWhere('username', 'like', '%' . $this->search . '%');
            });

            if($authUser) {
                $blockedIds = $authUser->getCachedBlockedIds();
                $query->whereNotIn('users.id', $blockedIds);
            }

            $users = $query->take($this->limit)->get();
        }
       
        $hasMore = $users->count() >= $this->limit;

        return view('livewire.user-followers', [
            'users' => $users,
            'hasMore' => $hasMore,
            'user' => $user
        ]);
    }
}
