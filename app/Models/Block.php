<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;

    protected $fillable = [

        'blocker_id',
        'blocked_id',
    ];


    // العلاقة مع المستخدم الذي قام بالحظر
    public function blocker(){

        return $this->belongsTo(User::class , 'blocker_id');

    }


    // العلاقة مع المستخدم الذي تم حظره
    public function blocked(){

        return $this->belongsTo(User::class , 'blocked_id');
    }
}
