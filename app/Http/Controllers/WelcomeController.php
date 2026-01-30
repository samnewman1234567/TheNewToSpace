<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Share;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WelcomeController extends Controller
{


    

    

    public function index()
    {
        $users = User::all();

        // البوستات الأصلية
        $posts = Post::with(['user', 'likes', 'shares.user'])
            ->withCount('likes', 'shares')
            ->get();




        // المشاركات
        $shares = Share::with(['user', 'post.user', 'post.likes', 'post.shares'])
            ->latest()
            ->get();

        // دمجهم مع بعض
        $feed = $posts->concat($shares)->sortByDesc('created_at');

        return view('welcome', [
            'users' => $users,
            'posts' => $feed,
        ]);
    }
}







































