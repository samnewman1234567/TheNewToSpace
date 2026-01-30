<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuggestionSuppress extends Model
{
    use HasFactory;

    protected $table = 'suggestion_suppress';
    protected $fillable = ['user_id', 'suggested_user_id'];
}
