<?php

namespace App\Http\Livewire;

use App\Models\Block;
use App\Models\User;
use Livewire\Component;

class BlockButton extends Component
{
    public $userId;
    public $isBlocked;

    public function mount($userId)
    {
        $this->userId = $userId;
        $this->isBlocked = auth()->user()->hasBlocked($this->userId);
    }

    public function toggleBlock()
    {
        $authUser = auth()->user();

        // 1. منع حظر النفس
        if ($authUser->id == $this->userId) {
            $this->emit('notify', ['message' => 'لا يمكنك حظر نفسك', 'type' => 'error']);
            return;
        }

        // 2. التحقق من الحظر مسبقاً (نفس منطق الكنتروللر)
        $existing = Block::where('blocker_id', $authUser->id)
            ->where('blocked_id', $this->userId)
            ->first();

        if ($existing) {
            // إلغاء الحظر
            $existing->delete();
            $this->isBlocked = false;
            $this->emit('notify', ['message' => 'Unblocked successfully']);
        } else {
            // إنشاء حظر جديد
            Block::create([
                'blocker_id' => $authUser->id,
                'blocked_id' => $this->userId,
            ]);

            // إلغاء المتابعة من الطرفين (كما في الكنتروللر)
            $authUser->unfollow($this->userId);
            User::find($this->userId)?->unfollow($authUser->id);

            $this->isBlocked = true;
            $this->emit('notify', ['message' => 'Blocked successfully']);

            // التوجيه لصفحة الخطأ إذا أردت (مثل الكنتروللر)
            return redirect()->route('blocked.index');
        }   
    }
    public function render()
    {
        return view('livewire.block-button');
    }
}
