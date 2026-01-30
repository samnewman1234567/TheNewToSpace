<?php

namespace App\Http\Livewire;

use App\Models\Post;
use App\Models\User;
use Livewire\Component;

class GlobalSearch extends Component
{
    // النص الذي كتبه المستخدم
    public $query = '';

    public function render()
    {
        $users = [];
        $posts = [];

        // نبحث فقط اذا كان المستخدم كتب اكثر من حرفين لتوفير موارد السيرفر
        if(strlen($this->query) >= 2) {
            $users = User::where('name', 'like', '%' .$this->query. '%')
            ->orWhere('username', 'like', '%' .$this->query. '%')
            ->take(5)
            ->get();

            $posts = Post::with('images')
            ->where('title_en', 'like', '%' . $this->query . '%')
            ->take(5)
            ->get();
        }
        return view('livewire.global-search', [
            'users' => $users,
            'posts' => $posts
        ]);
    }
}
