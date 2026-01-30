<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\DailyStat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Share;
use App\Models\Save;
use App\Models\Follow;
use App\Models\FollowRequest;
use App\Models\Notification;
use App\Models\Story;
use App\Models\StoryView;
use App\Models\StoryViews;

class DashboardController extends Controller
{
   function index(Request $request)
{
    // 📊 الإحصائيات الأساسية
    $stats = [
        'users' => User::count(),
        'posts' => Post::count(),
        'comments' => Comment::count(),
        'likes' => Like::count(),
        'shares' => Share::count(),
        'saves' => Save::count(),
        'follows' => Follow::count(),
        'followRequests' => FollowRequest::count(),
        'notifications' => DB::table('notifications')->count(),
        'blocks' => Block::count(),
    ];




    // ⏰ آخر 24 ساعة
    $lastDay = Carbon::now()->subDay();

    // 🔍 متغير البحث
    $search = $request->input('search');

    // 👥 المستخدمين الجدد (مع البحث)
    $recentUsersQuery = DailyStat::where('type', 'user')
        ->where('created_at', '>=', $lastDay)
        ->with('user')
        ->latest();

    if ($search) {
        $recentUsersQuery->whereHas('user', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $recentUsers = $recentUsersQuery->take(10)->get()->pluck('user');




    
    // 🖼️ المنشورات الجديدة (مع البحث)
    $recentPostsQuery = DailyStat::where('type', 'post')
        ->where('created_at', '>=', $lastDay)
        ->with('post.images', 'post.user')
        ->latest();

    if ($search) {
        $recentPostsQuery->whereHas('post', function ($q) use ($search) {
            $q->where('title_en', 'like', "%{$search}%")
              ->orWhere('title_ar', 'like', "%{$search}%")
              ->orWhereHas('user', function ($q2) use ($search) {
                  $q2->where('name', 'like', "%{$search}%");
              });
        });
    }

    $recentPosts = $recentPostsQuery->take(5)->get()->pluck('post');





    // التعليقات الجديدة مع البحث 
    $recentCommentsQuery  = DailyStat::where('type','comment')
    ->where('created_at' , '>=' , $lastDay)
    ->with('comment.user' , 'comment.post')
    ->latest();

    if($search) {
        $recentCommentsQuery->whereHas('comment' , function ($q) use ($search) {
            $q->where('comment_en' , 'like' , "%{$search}%")
            ->orWhereHas('user' , function ($q2) use ($search) {
                $q2->where('name' , 'like' , "%{$search}%");
            });
        });
    }


    $recentComments = $recentCommentsQuery->take(5)->get()->pluck('comment');











    // ✅ تمرير البيانات للواجهة
    return view('dashboard', compact('stats', 'recentUsers', 'recentPosts', 'recentComments', 'search'));

}

}



















































//  $users = User::all();
//         $categories = DB::table('categories')->select("id","title_".app()->getLocale() ." as sam","description_".app()->getLocale() ." as evans")->get();
//         $posts = DB::table("posts")->select("id","post_image","title_".app()->getLocale() ." as mohamed","description_".app()->getLocale() ." as osama")->get();
//         $comments = DB::table("comments")->select("id","user_id","comment_".app()->getLocale() ." as mask")->get();
//         return view("dashboard",["user"=>$users,"category"=>$categories,"post"=>$posts,"comment"=>$comments]);