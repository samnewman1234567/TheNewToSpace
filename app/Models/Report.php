<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory;

    use SoftDeletes;
     protected $fillable = [
        'reporter_id',
        'reportable_id',
        'reportable_type',
        'reason',
        'details',
        'status',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function reportable()
    {
        return $this->morphTo();
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    // للمستقبل (لوحة المشرف)
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
   
}
