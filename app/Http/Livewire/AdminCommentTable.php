<?php

namespace App\Http\Livewire;

use App\Models\Comment;
use Livewire\Component;
use Livewire\WithPagination;

class AdminCommentTable extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    protected function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $comments = Comment::with(['user', 'post', 'likes'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('comment_ar', 'like', "%{$this->search}%")
                      ->orWhere('comment_en', 'like', "%{$this->search}%")
                      ->orWhereHas('user', function ($u) {
                          $u->where('name', 'like', "%{$this->search}%");
                      })
                      ->orWhereHas('post', function ($p) {
                          $p->where('title_en', 'like', "%{$this->search}%");
                      });
                });
            })
            ->whereNull('parent_id') // لعرض التعليقات الأساسية فقط كما في كودك
            ->latest()
            ->paginate(12);

        return view('livewire.admin-comment-table', [
            'comments' => $comments
        ]);
    }
}
