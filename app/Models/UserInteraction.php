<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class UserInteraction extends Model
{
    use HasFactory;

    protected $fillable = ['user_id' , 'target_user_id' . 'score'];

    // تسجيل تفاعل او زيادة النقاط
    public static function recordInteraction($userId , $targetUserId , $points)
    {
        // منع تسجيل التفاعل مع النفس
        if($userId == $targetUserId) return; 

        DB::table('user_interactions')->updateOrInsert(
            ['user_id' => $userId, 'target_user_id' => $targetUserId],
            ['score' => DB::raw("score + $points"), 'updated_at' => now()]
        );
    }


    public static function getInteractionScores($userId)
    {
        return DB::table('user_interactions')
        ->where('user_id' , $userId)
        ->pluck('score' , 'target_user_id');
    }
}
