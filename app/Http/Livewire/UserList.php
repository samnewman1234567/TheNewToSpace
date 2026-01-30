<?php

namespace App\Http\Livewire;

use App\Models\Block;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class UserList extends Component
{
    public $search = '';
    public $limit = 16;

    public function updatedSearch()
    {
        $this->limit = 16;
    }

    public function loadMore()
    {
        $this->limit += 16;
    }

    public function render()
    {
       $authUser = auth()->user();

    // 1. تحديد الحد الأقصى (Limit) بناءً على حالة تسجيل الدخول
    if (!$authUser) {
        // إذا كان زائر، نجمد الـ limit عند 10 فقط ولا نسمح بزيادته
        $currentLimit = 10;
        $this->search = ''; // اختيارياً: منع الزوار من استخدام البحث للحفاظ على الخصوصية
    } else {
        $currentLimit = $this->limit;
    }

    // 2. جلب قائمة المستخدمين من الكاش (كما فعلت أنت)
    $cachedUsers = Cache::remember('general_explore_list', now()->addMinutes(30), function () {
        return User::select('id', 'name', 'username', 'profile_image', 'country')
            ->where('is_private', false)
            ->latest()
            ->take(100)
            ->get();
    });

    if($this->search && $authUser) { // السماح بالبحث فقط للمسجلين
        $query = User::query()->select('id', 'name', 'username', 'profile_image', 'country');
        
        $query->where(function($q) {
            $q->where('name', 'like', '%' . $this->search . '%')
              ->orWhere('username', 'like', '%' . $this->search . '%');
        });

        $blockedIds = $authUser->getCachedBlockedIds();
        $query->where('id', '!=' , $authUser->id)
              ->whereNotIn('id', $blockedIds);
        
        $users = $query->take($currentLimit)->get();
    } else {
        // 3. فلترة الكاش للزوار أو البحث الفارغ
        $blockedIds = $authUser ? $authUser->getCachedBlockedIds() : [];
        $authId = $authUser ? $authUser->id : null;

        $users = $cachedUsers->filter(function ($user) use ($blockedIds, $authId) {
            return $user->id !== $authId && !in_array($user->id, $blockedIds);
        })->take($currentLimit);
    } 

    // 4. تحديد هل يوجد المزيد (فقط للمسجلين)
    $hasMore = $authUser ? ($users->count() >= $currentLimit) : false;

    return view('livewire.user-list', [
        'users' => $users,
        'hasMore' => $hasMore,
    ]);
    }
}
