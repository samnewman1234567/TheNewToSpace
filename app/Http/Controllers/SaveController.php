<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class SaveController extends Controller
{
    // حفظ او الغاء المشروع 

   
    public function toggle(Post $post)
{
    $user = auth()->user();
    
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // استخدام toggle() من لارافل يقوم بالعملية تلقائياً (Attach if not exists, Detach if exists)
    $result = $user->savedPosts()->toggle($post->id);
    
    // نتحقق هل تمت الإضافة أم الحذف
    $saved = count($result['attached']) > 0;

    return response()->json(['saved' => $saved]);
}

    // عرض جميع المنشورات للمستخدم الحالي

    public function index()
    {
      

        return view("Posts.saved");
    }
}
