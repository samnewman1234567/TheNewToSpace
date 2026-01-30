<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AdminUserTable extends Component
{
    use WithPagination;

    public $search = '';
    public $role = '';
    public $status = '';

    // لاعادة الترقيم للصفحة الاولى عند كتابة شئ جديد في البحث
    protected $updatesQueryString = ['search', 'role', 'status'];

    public function updatingSearch()
    {
        $this->resetPage();
    }


    public function render()
    {
       // نفس المحرك الذي كان في الكنتروللر
        $users = User::withCount(['posts', 'comments', 'followersUsers', 'followingUsers'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('username', 'like', "%{$this->search}%");
                });
            })
            ->when($this->role, function ($query) {
                $query->where('role', $this->role);
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.admin-user-table', [
            'users' => $users
        ]);
    }
}
