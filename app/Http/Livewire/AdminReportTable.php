<?php

namespace App\Http\Livewire;

use App\Models\Report;
use Livewire\Component;
use Livewire\WithPagination;

class AdminReportTable extends Component
{
    use WithPagination;

    public $status = 'pending';
    public $type = '';
    public $reason = '';

    protected $queryString = ['status', 'type', 'reason'];

    public function updatingStatus() {$this->resetPage();}


    public function render()
    {
       $reports = Report::with(['reporter', 'reportable'])
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->when($this->type, function ($query) {
                $query->where('reportable_type', 'App\Models\\' . ucfirst($this->type));
            })
            ->when($this->reason, function ($query) {
                $query->where('reason', $this->reason);
            })
            ->latest()
            ->paginate(12);

        return view('livewire.admin-report-table', [
            'reports' => $reports
        ]);
    }
}
