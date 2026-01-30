<?php

namespace App\Http\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class AdminPostTable extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Post::with(['user', 'images']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('title_en', 'like', "%{$this->search}%")
                  ->orWhereHas('user', function ($u) {
                      $u->where('name', 'like', "%{$this->search}%");
                  });
            });
        }

        return view('livewire.admin-post-table', [
            'posts' => $query->orderBy('id', 'desc')->paginate(12)
        ]);
    }
}
