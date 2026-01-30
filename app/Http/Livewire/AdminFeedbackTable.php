<?php

namespace App\Http\Livewire;

use App\Models\Feedback;
use Livewire\Component;
use Livewire\WithPagination;

class AdminFeedbackTable extends Component
{
    use WithPagination;

    public $search = '';
    public $rating = '';

    protected $queryString = ['search', 'rating'];

    public function updatingSearch() {$this->resetPage();}
    public function updatingRating() {$this->resetPage();}


    public function render()
    {
        $feedbacks = Feedback::with('user')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('message', 'like', "%{$this->search}%")
                      ->orWhereHas('user', function ($u) {
                          $u->where('name', 'like', "%{$this->search}%");
                      });
                });
            })
            ->when($this->rating, function ($query) {
                $query->where('rating', $this->rating);
            })
            ->latest()
            ->simplePaginate(10);

        return view('livewire.admin-feedback-table', [
            'feedbacks' => $feedbacks
        ]);
    }
}
