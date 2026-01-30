<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class BlockedUsersList extends Component
{
    public $search = '';
    public $limit = 15;

    public function updatedSearch()
    {
        $this->limit = 15;
    }

    public function loadMore()
    {
        $this->limit += 15;
    }

    public function unblock($userId)
    {
        $authUser = auth()->user();
        $authUser->blockedUsers()->detach($userId);

        // ✅ مسح كاش القائمة الكاملة وكاش الـ IDs
       Cache::forget('blocked_users_full_' . $authUser->id);
       Cache::forget('blocked_ids_' . $authUser->id);
       Cache::forget('blocked_ids_' . $userId);

        $this->emit('notify', ['message' => 'User unblocked successfully']);
    }

    public function render()
    {
        $authUser = auth()->user();

        
        if ($this->search) {
            $blockedUsers = $authUser->blockedUsers()->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('username', 'like', '%' . $this->search . '%');
            })
            ->take($this->limit)
            ->get();

        } else {
            $blockedUsers = Cache::remember('blocked_users_full_' . $authUser->id, now()->addHours(12), function () use ($authUser) {
                return $authUser->blockedUsers()->take(100)->get();
            });

            $blockedUsers = $blockedUsers->take($this->limit);

        }

        $hasMore = $blockedUsers->count() >= $this->limit;

        return view('livewire.blocked-users-list', [
            'blockedUsers' => $blockedUsers,
            'hasMore' => $hasMore
        ]);
    }
}
