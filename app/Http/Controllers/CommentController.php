<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\DailyStat;
use App\Models\Post;
use App\Models\User;
use App\Models\UserInteraction;
use App\Notifications\CommentNotification;
use App\Notifications\CommentReplyNotification;
use App\Notifications\FollowedCommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{


   public function index()
{
  return view('Comments.index');
}










    function show($id)
    {

        $comment = Comment::with([
            'user',
            'post.images',
            'replies.user',
            'parent.user'
        ])->findOrFail($id);

        return view('Comments.show', compact('comment'));
        
    }




    public function delete($id)
{
    $comment = Comment::find($id);

    if (!$comment) {
        return redirect()->route('comments.index')->with('error', 'Comment not found ❌');
    }

    // حذف التعليق
    $comment->delete();

    return redirect()->route('comments.index')->with('message', 'Comment deleted successfully');
}






    
    public function create()
{
    // نحضر جميع المستخدمين والمنشورات لعرضهم في القوائم المنسدلة
    $users = User::select('id', 'name')->get();
    $posts = Post::select('id', 'title_en')->get();

    return view('Comments.create', compact('users', 'posts'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'comment_en' => 'required|string|max:255',
        'user_id' => 'required|exists:users,id',
        'post_id' => 'required|exists:posts,id',
        'status' => 'required|boolean',
    ]);

    Comment::create($validated);

    return redirect()->route('comments.index')->with('message', 'Created successfully ✅');
}




    // 🟢 صفحة التعديل
    public function edit($id)
    {
        $comment = Comment::with(['user', 'post'])->findOrFail($id);

        // نرسل بيانات المستخدم والمنشور مع التعليق
        return view('Comments.edit', compact('comment'));
    }

    // 🟢 تحديث التعليق
 public function update(Request $request, $id)
{
    $comment = Comment::findOrFail($id);

    $validated = $request->validate([
        'comment_en' => 'required|string|max:255',
        'user_id' => 'required|exists:users,id',
        'post_id' => 'required|exists:posts,id',
        'status' => 'required|boolean',
    ]);

    $comment->update($validated);

    return redirect()->route('comments.index')->with('message', 'Updated successfully ✅');
}
























    // ======================================================================
    // ======================================================================










public function viewComments(Post $post)
{
    // يمكنك الإبقاء على التحقق من وجود المستخدم إذا كان تسجيل الدخول إجبارياً لرؤية التعليقات
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // نحمل فقط الصور الخاصة بالبوست لعرضها في رأس صفحة التعليقات
    $post->load('images');

    // لاحظ: حذفنا استعلام التعليقات والحظر بالكامل من هنا
    return view('Ucomments.view', compact('post'));
}















    public function storeComment(Request $request, $postId)
    {
        $request->validate([
            'comment_en' => 'required|string|max:1000',
        ]);


        $post = Post::findOrFail($postId);
        $authUser = auth()->user();

        // تحقق من السماح بالتعليق
        if(!$post->canAcceptCommentsFrom($authUser)) {
            return back()->with('error', 'Comments are disabled for this post.');
        }

       $comment = Comment::create([
            'comment_en' => $request->comment_en,
            'post_id'    => $postId,
            'user_id'    => auth()->id(),
            'parent_id'  => $request->parent_id,
        ]);



        // تسجيل التفاعل بين المعلق و صاحب المنشور 
        if($post->user_id !== $authUser->id) {
            UserInteraction::updateOrInsert(
                ['user_id' => $authUser->id, 'target_user_id' => $post->user_id],
                [
                    'score' => DB::raw('score + 3'),
                    'updated_at' => now()
                ]
                );
        }


  
        DailyStat::create([
               'type' => 'comment',
                'reference_id' => $comment->id,
           ]);



        // ارسال اشعار لصاحب المنشور

        // إرسال إشعار لصاحب المنشور مرة واحدة فقط
        if ($post->user_id !== auth()->id()) {
            $post->user->notify(new CommentNotification(auth()->user(), $post));
        }





        // ارسال اشعار للمتابعين المشتركين

        // المستخدم الذي كتب التعليق
        $commenter = auth()->user();

        // صاحب المنشور
        $postAuthor = $post->user;

        // جلب كلا من متابعي A & B
         
        $followersOfCommenter = $commenter->followersUsers()->pluck('follower_id')->toArray();
        $followersOfPostAuthor = $postAuthor->followersUsers()->pluck('follower_id')->toArray();

        // ايجاد المستخدمين الذين يتابعون كلايهما
        $mutualFollowers = array_intersect($followersOfCommenter , $followersOfPostAuthor);

        if(!empty($mutualFollowers)) {

            $usersToNotify = User::whereIn('id' , $mutualFollowers)->get();

            foreach($usersToNotify as $follower) {
                // تجاهل حالة لو كان نفس الشخص صاحب التعليق او المنشور
                if($follower->id !== $commenter->id && $follower->id !== $postAuthor->id) {
                    $follower->notify(new FollowedCommentNotification($comment));
                }
            }
        }



        // if isset ajax request
        if($request->expectsJson()) {
            $html = view('Ucomments.partials.comment', [
                'comment' => $comment,
                'post' => $post
            ])->render();

            return response()->json(['success' => true, 'html' => $html]);
        }



        return back()->with('success', 'Comment added successfully.');
    }





    public function reply(Request $request, Comment $comment)
{
    $request->validate([
        'comment_en' => 'required|string|max:500',
        'parent_id'  => 'nullable|exists:comments,id',
    ]);

    $authUser = auth()->user();
    $post = $comment->post;

    // تحقق من السماح بالتعليق
    if(!$post->canAcceptCommentsFrom($authUser)) {
        return back()->with('error', 'Comments are disabled for this post.');
    }

    // ✅ تعريف التعليق الأصلي أولاً
    $originalComment = $comment->parent_id 
        ? Comment::find($comment->parent_id) 
        : $comment;

    $reply = new Comment();
    $reply->comment_en = $request->comment_en;
    $reply->user_id = auth()->id();
    $reply->post_id = $comment->post_id;
    $reply->parent_id = $request->parent_id ?? $comment->id;
    $reply->save();

    // ✅ تسجيل التفاعل بين كاتب الرد وصاحب التعليق الأصلي
    if ($originalComment && $originalComment->user_id !== $authUser->id) {
        UserInteraction::updateOrInsert(
            ['user_id' => $authUser->id, 'target_user_id' => $originalComment->user_id],
            [
                'score' => DB::raw('score + 2'),
                'updated_at' => now()
            ]
        );
    }

    // ✅ إرسال إشعار لصاحب التعليق الأصلي
    if ($originalComment && $originalComment->user_id !== auth()->id()) {
        $originalComment->user->notify(
            new CommentReplyNotification(auth()->user(), $reply)
        );
    }




    // if isset ajax request
    if($request->expectsJson()) {
        $html = view('Ucomments.partials.reply', [
            'reply' => $reply,
            'comment' => $comment,
            'post' => $post
        ])->render();

        return response()->json(['success' => true, 'html' => $html]);
    }





    return back()->with('success', 'Reply added successfully.');
}

  


public function loadReplies(Request $request, Comment $comment)
{
    $authUser = auth()->user();
    $offset = $request->query('offset', 0);
    $limit = 5;

    // تجهيز استعلام الردود
    $query = $comment->replies()
        ->with('user')
        ->orderBy('created_at', 'asc');

    // تطبيق فلترة الحظر
    if ($authUser) {
        // المستخدمين الذين قام هذا المستخدم بحظرهم
        $blocked = $authUser->blockedUsers()->pluck('users.id');

        // المستخدمين الذين حظروا هذا المستخدم
        $blockedMe = $authUser->blockedBy()->pluck('users.id');

        // فلترة الردود من المستخدمين المحظورين
        $query->whereNotIn('user_id', $blocked)
            ->whereNotIn('user_id', $blockedMe);
    }

    // نستخدم offset + limit كما هو
    $replies = $query
        ->skip($offset)
        ->take($limit + 1)
        ->get();

    // تحديد هل يوجد المزيد
    $hasMore = $replies->count() > $limit;

    // إزالة الرد الإضافي
    $replies = $replies->take($limit);

    // Render HTML
    $html = '';
    foreach ($replies as $reply) {
        $html .= view('Ucomments.partials.reply', [
            'reply' => $reply,
            'post' => $comment->post
        ])->render();
    }

    return response()->json([
        'success' => true,
        'html' => $html,
        'hasMore' => $hasMore
    ]);
}










    public function updateComment(Request $request, Comment $comment)
    {
        // تحقق إن المستخدم هو صاحب التعليق أو أدمين
        if (auth()->id() !== $comment->user_id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'comment_en' => 'required|string|max:500',
        ]);

        $comment->update([
            'comment_en' => $request->comment_en,
        ]);


        // if isset ajax request
        if($request->expectsJson()) {
            $html = view('Ucomments.partials.comment', [
                'comment' => $comment,
                'post' => $comment->post
            ])->render();

            return response()->json(['success' => true, 'html' => $html]);
        }


        return back()->with('success', 'Comment updated successfully.');
    }

    // ✅ حذف التعليق أو الرد
    public function destroy(Request $request, Comment $comment)
{
    // تحقق إن المستخدم هو صاحب التعليق أو أدمين
    if (auth()->id() !== $comment->user_id && auth()->user()->role !== 'admin') {
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }
        abort(403, 'Unauthorized');
    }

    $comment->delete();

    if ($request->expectsJson()) {
        return response()->json(['success' => true, 'message' => 'Comment deleted successfully.']);
    }

    return back()->with('success', 'Comment deleted successfully.');
}

}
