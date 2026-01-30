<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Collection;

class FollowRecommendationService
{
    /**
     * اقترح مستخدمين للمتابعة
     *
     * @param \App\Models\User $user
     * @param int $limit
     * @param array $options // يمكن توسيعها: ['exclude_verified' => true, 'min_mutual' => 1]
     * @return \Illuminate\Support\Collection
     */
   


    public function suggestUsers(User $user, int $limit = 10): Collection
{
    $current = (int) $user->id;

    // الأشخاص الذين يجب إخفاؤهم
    $suppressed = DB::table('suggestion_suppress')
        ->where('user_id', $current)
        ->pluck('suggested_user_id')
        ->toArray();

    $suppressedList = implode(',', $suppressed) ?: '0';

    /*
    -----------------------------------------------------
    1) First-degree (Mutual Followers)
    -----------------------------------------------------
    */
    $sql1 = "
        SELECT 
            f2.followed_id AS candidate_id,
            COUNT(*) AS score
        FROM follows f1
        JOIN follows f2 ON f1.followed_id = f2.follower_id
        WHERE f1.follower_id = :uid1
          AND f2.followed_id <> :uid2
          AND f2.followed_id NOT IN (
              SELECT followed_id FROM follows WHERE follower_id = :uid3
          )
          AND f2.followed_id NOT IN ($suppressedList)
        GROUP BY f2.followed_id
    ";

    $firstDegree = DB::select($sql1, [
        'uid1' => $current,
        'uid2' => $current,
        'uid3' => $current,
    ]);

    /*
    -----------------------------------------------------
    2) Second-degree (Friends of Friends)
    -----------------------------------------------------
    */
    $sql2 = "
        SELECT 
            f3.followed_id AS candidate_id,
            COUNT(*) * 0.5 AS score
        FROM follows f1
        JOIN follows f2 ON f1.followed_id = f2.follower_id
        JOIN follows f3 ON f2.followed_id = f3.follower_id
        WHERE f1.follower_id = :uid4
          AND f3.followed_id <> :uid5
          AND f3.followed_id NOT IN (
              SELECT followed_id FROM follows WHERE follower_id = :uid6
          )
          AND f3.followed_id NOT IN ($suppressedList)
        GROUP BY f3.followed_id
    ";

    $secondDegree = DB::select($sql2, [
        'uid4' => $current,
        'uid5' => $current,
        'uid6' => $current,
    ]);

    /*
    -----------------------------------------------------
    دمج النتائج
    -----------------------------------------------------
    */
    $scores = [];

    foreach ($firstDegree as $row) {
        $scores[$row->candidate_id] = ($scores[$row->candidate_id] ?? 0) + $row->score;
    }

    foreach ($secondDegree as $row) {
        $scores[$row->candidate_id] = ($scores[$row->candidate_id] ?? 0) + $row->score;
    }

    if (empty($scores)) {
        return collect();
    }

    arsort($scores);
    $topIds = array_slice(array_keys($scores), 0, $limit);

    return User::whereIn('id', $topIds)
        ->get()
        ->sortByDesc(fn($u) => $scores[$u->id])
        ->map(function ($u) use ($scores) {
            $u->recommendation_score = $scores[$u->id];
            return $u;
        })
        ->values();
}

 

}



