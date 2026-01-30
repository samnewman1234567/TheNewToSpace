<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'reference_id',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'reference_id');
    }


    public function post()
    {
        return $this->belongsTo(Post::class, 'reference_id');
    }


    public function comment()
    {
        return $this->belongsTo(Comment::class, 'reference_id');
    }
}
