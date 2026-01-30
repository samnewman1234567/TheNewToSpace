<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\Share;
use App\Models\User;
use App\Notifications\NewPostNotification;
use App\Services\FollowRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use App\Services\UserRecommendationService;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;






class PostController extends Controller
{



    public function index()
    {
    return view('Posts.index');

    }






    // عرض المنشور في لوحة التحكم
    public function showD($id)
{
    // نحضر البوست مع صوره والمستخدم المرتبط به
    $post = Post::with(['images', 'user'])->findOrFail($id);

    // نرسل البوست إلى صفحة العرض
    return view('Posts.show', compact('post'));
}





// عرض المنشور في صفحة المستخدمين

    function show($id)
    {

        $post = Post::with('images')->findOrFail($id);
        return view("Posts.show", ["post" => $post]);
    }




    function delete($id)
{
    // 1. البحث عن المنشور مع صوره في استعلام واحد (Eager Loading) لتحسين الأداء
    $post = Post::with('images')->findOrFail($id);

    // 2. حذف الصور الفرعية المرتبطة (من جدول post_images)
    foreach ($post->images as $img) {
        $extraImagePath = 'posts/' . $img->image;
        if (Storage::disk('public')->exists($extraImagePath)) {
            Storage::disk('public')->delete($extraImagePath);
        }
        // حذف سجل الصورة من قاعدة البيانات
        $img->delete();
    }

    // 3. حذف الصورة الرئيسية (حقل post_image في جدول posts)
    if ($post->post_image) {
        $mainImagePath = 'posts/' . $post->post_image;
        if (Storage::disk('public')->exists($mainImagePath)) {
            Storage::disk('public')->delete($mainImagePath);
        }
    }

    // 4. حذف المنشور نفسه من قاعدة البيانات
    $post->delete();

    // عند إضافة منشور جديد أو مشاركة جديدة
   Cache::forget("user_profile_" . auth()->id() . "_tab_posts");
   Cache::forget("user_profile_" . auth()->id() . "_tab_shares");
   Cache::forget("user_profile_" . auth()->id() . "_tab_all");

    return redirect()->route('posts.index')->with('message', 'Post and all associated images deleted successfully ✅');
}




    function create()
    {

        return view("Posts.create");
    }




    public function store(Request $request)
{
    // 1. التحقق من البيانات
    $validated = $request->validate([
        'title_en' => 'required|string|max:255',
        'description_en' => 'required|string',
        'user_id' => 'required|integer|exists:users,id',
        'status' => 'required|in:0,1',
        'post_images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096'
    ]);

    // 2. إنشاء المنشور
    $post = Post::create([
        'title_en' => $request->title_en,
        'description_en' => $request->description_en,
        'user_id' => $request->user_id,
        'status' => $request->status,
    ]);



    // 3. رفع ومعالجة الصور
   if ($request->hasFile('post_images')) {
       foreach ($request->file('post_images') as $image) {
        // 1. توليد اسم فريد بصيغة WebP
        $imageName = time() . '_' . uniqid() . '.webp';

        // 2. معالجة الصورة باستخدام التدفق الجديد (V3)
        $img = Image::read($image);

        // تصغير العرض إلى 1200px (أو 1600px كما تفضل) مع الحفاظ على التناسب تلقائياً
        // التابع scale يضمن عدم تكبير الصور الصغيرة، بل يصغر الكبيرة فقط
        $img->scale(width: 1200); 

        // تحويل لـ WebP مع ضغط متوازن (جودة 75% ممتازة للمنشورات)
        $encoded = $img->toWebp(75);

        // 3. التخزين باستخدام Laravel Storage (يتكفل بإنشاء المجلدات تلقائياً)
        Storage::disk('public')->put('posts/' . $imageName, (string) $encoded);

        // 4. حفظ البيانات في قاعدة البيانات عبر العلاقة
        $post->images()->create([
            'image' => $imageName,
        ]);
    }
}


    // عند إضافة منشور جديد أو مشاركة جديدة
   Cache::forget("user_profile_" . auth()->id() . "_tab_posts");
   Cache::forget("user_profile_" . auth()->id() . "_tab_shares");
   Cache::forget("user_profile_" . auth()->id() . "_tab_all");

    return redirect()->route('posts.index')->with('message', 'Post created successfully 🎉');
}





    public function editD($id)
{
    // تحميل المنشور مع الصور المرتبطة به
    $post = Post::with('images')->findOrFail($id);
    return view('Posts.edit', compact('post'));
}




public function updateD(Request $request, $id)
{
    $post = Post::findOrFail($id);

    $request->validate([
    'title_en' => 'required|max:255',
    'slug'     => 'required|unique:posts,slug,' . $post->id, // فريد باستثناء هذا المنشور
   ]);

    $newSlug = $request->slug ? Illuminate\Support\Str::slug($request->slug) : Illuminate\Support\Str::slug($request->title_en);

    // ✅ 1. تحديث البيانات الأساسية
    $post->update([
        'title_en' => $request->title_en,
        'description_en' => $request->description_en,
        'status' => $request->status,
        'slug' => $newSlug,
    ]);

    // ✅ 2. حذف الصور التي تم تحديدها للحذف (إدارة المساحة)
    if ($request->has('delete_images')) {
        foreach ($request->delete_images as $imageId) {
            $image = PostImage::find($imageId);
            if ($image) {
                // الحذف من الـ Storage
                if (Storage::disk('public')->exists('posts/' . $image->image)) {
                    Storage::disk('public')->delete('posts/' . $image->image);
                }
                // الحذف من قاعدة البيانات
                $image->delete();
            }
        }
    }

    // ✅ 3. رفع الصور الجديدة مع الـ Resize
  if ($request->hasFile('post_images')) {
    foreach ($request->file('post_images') as $imageFile) {
        // 1. توليد اسم فريد بصيغة WebP
        $imageName = time() . '_' . uniqid() . '.webp';

        // 2. قراءة ومعالجة الصورة باستخدام التدفق الجديد (V3)
        $img = Image::read($imageFile);

        // 3. منطق الـ Resize الذكي:
        // التابع scale سيقوم بتصغير العرض لـ 1600px فقط إذا كانت الصورة أكبر من ذلك،
        // وسيحافظ على الأبعاد (Proportions) تلقائياً.
        $img->scale(width: 1600);

        // 4. الضغط والتحويل لصيغة WebP بجودة 80% (ممتازة للمنشورات)
        $encoded = $img->toWebp(80);

        // 5. التخزين باستخدام Laravel Storage (أكثر أماناً وينشئ المجلدات تلقائياً)
        Storage::disk('public')->put('posts/' . $imageName, (string) $encoded);

        // 6. الحفظ في قاعدة البيانات
        PostImage::create([
            'post_id' => $post->id,
            'image' => $imageName,
        ]);
    }
}

     // عند إضافة منشور جديد أو مشاركة جديدة
    Cache::forget("user_profile_" . auth()->id() . "_tab_posts");
    Cache::forget("user_profile_" . auth()->id() . "_tab_shares");
    Cache::forget("user_profile_" . auth()->id() . "_tab_all");

    return redirect()->route('posts.index')->with('message', '✅ Post updated successfully');
}




    // ===========================================================================
    // ===========================================================================
    // ===========================================================================
    // ===========================================================================




    function post(Request $request)
    {

    $user = auth()->user();
    $userId = $user->id;

        $validated = $request->validate([
            'post_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'title_en' => 'required_without:youtube_url',
            'title_ar' => 'nullable',
            'description_en' => 'required_without:youtube_url',
            'description_ar' => 'nullable',
            'youtube_url' => 'nullable|url',
        ]);





        // 1. إنشاء كائن جديد من الموديل
    $post = new Post();

// 2. تعبئة الحقول يدوياً (هذا يتجاوز مشكلة الـ fillable)
    $post->title_en = $request->title_en ?? ($request->youtube_url ? 'Video Post' : 'Untitled');
    $post->title_ar = $request->title_ar;
    $post->description_en = $request->description_en ?? '';
    $post->description_ar = $request->description_ar;
    $post->youtube_url = $request->youtube_url; // السطر الذي كان يفشل
    $post->user_id = auth()->id();

// 3. إضافة الحقول الإجبارية الأخرى (تأكد من وجودها)
    $post->slug = \Str::slug($post->title_en) . '-' . time();
    $post->category_id = $request->category_id ?? 1; 
    $post->status = 1;


// 4. الحفظ الفعلي
    $post->save();

// الآن يمكنك متابعة كود حفظ الصور باستخدام $post->id

      if ($request->hasFile("post_images")) {
            foreach ($request->file("post_images") as $image) {
            // 1. توليد اسم فريد بصيغة WebP دائماً لتوحيد الضغط والأداء
           $imageName = time() . "_" . uniqid() . ".webp";

          // 2. قراءة الصورة باستخدام Intervention V3
          $img = Image::read($image);
        
          // 3. منطق الـ Resize الذكي: 
          // سيقوم بتصغير العرض إلى 1600px فقط إذا كانت الصورة أكبر من ذلك
          // وسيحافظ على الأبعاد (Aspect Ratio) تلقائياً
          $img->scale(width: 1600);

          // 4. الضغط والتحويل إلى WebP (جودة 75 أو 80 مثالية جداً)
          // هذا السطر يغنينا عن imagepng و imagejpeg والشروط المعقدة
          $encoded = $img->toWebp(75);

          // 5. الحفظ باستخدام Laravel Storage (يتكفل بإنشاء المجلدات تلقائياً)
          Storage::disk('public')->put('posts/' . $imageName, (string) $encoded);

          // 6. تسجيل الصورة في قاعدة البيانات
          $post->images()->create([
              'image' => $imageName,
          ]);
    }
    }

        // ارسال اشعار للمتابعين

        $author = auth()->user();

        if(!$author){
            abort(401);
        }

        $followers = $author->followersUsers()->get();

        foreach ($followers as $follower) {
            $follower->notify(new NewPostNotification($post));
        }




        Cache::forget("user_profile_{$userId}_tab_posts");
        Cache::forget("user_profile_{$userId}_tab_all");

        // نمسح كاش عداداتي (لأن عدد الـ Posts تغير)
        Cache::forget("user_profile_counts_" . auth()->id());


        return redirect()->route('welcome')->with("success", "Post uploaded successfully");
    }






    public function editpost($id)
    {
        $post = Post::findOrFail($id);

        if (Auth::id() !== $post->user_id) {
            abort(403, 'Unauthorized');
        }

        return view('profile.post.edit', compact('post'));
    }






    public function toggleComments(Request $request , $id)
    {
        $post = Post::findOrFail($id);

        // السماح فقط لصاحب البوست
        if(Auth::id() !== $post->user_id) {
            abort(403, 'Unauthorized');
        }

        //نعطيل التليقات تحديث الحالة

        $post->comments_disabled = $request->boolean('comments_disabled');
        $post->save();

        return back()->with('success', 'Comment settings updated successfully.');
    }









    public function destroy($id)
    {
        $post = Post::with('images')->findOrFail($id);

        // السماح فقط لصاحب البوست
        if (Auth::id() !== $post->user_id) {
            abort(403, 'Unauthorized');
        }

      
        // ✅ حذف الصور من السيرفر (المكان الحقيقي) + الجدول
foreach ($post->images as $image) {
    // نحدد المسار النسبي داخل القرص العام (public disk)
    $filePath = 'posts/' . $image->image;

    // التحقق من وجود الملف وحذفه عبر نظام الـ Storage
    if (Storage::disk('public')->exists($filePath)) {
        Storage::disk('public')->delete($filePath);
    }

    // حذف السجل من قاعدة البيانات
    $image->delete();
}

        // حذف البوست نفسه
        $post->delete();

        // عند إضافة منشور جديد أو مشاركة جديدة
       Cache::forget("user_profile_" . auth()->id() . "_tab_posts");
       Cache::forget("user_profile_" . auth()->id() . "_tab_shares");
       Cache::forget("user_profile_" . auth()->id() . "_tab_all");

        return redirect()->route('profile.show', $post->user->username)
            ->with('success', 'Post and all images deleted successfully.');
    }




    public function showpost(Post $post)
    {
        
        $post->load(['images', 'user']);

        // نعرض صفحة show ونمرر البوست
        return view('profile.post.show', compact('post'));
    }





    public function recordView(Request $request)
    {
        $userId = auth()->id();
        $postId = $request->post_id;
        $shareId = $request->share_id;

        // لمنع تكرار السجلات لنفس المستخدم في نفس اليوم نستخدم updateOrCreate
        DB::table('post_views')->updateOrInsert(
            [
                'user_id' => $userId,
                'post_id' => $postId,
                'share_id' => $shareId,
                'created_at' => now()->startOfDay()
            ],
            ['updated_at' => now()]
        );

        return response()->json(['status' => 'success']);
    }




    // search

    public function search(Request $request, FollowRecommendationService $recommendationService)
{
    $query = $request->input('query');
    $authUser = auth()->user();

    $postsQuery = \App\Models\Post::query()
        ->with(['user:id,name,username,is_private,profile_image,comment_privacy'])
        ->where(function ($q) use ($query) {
            $q->where('title_en', 'like', "%{$query}%")
              ->orWhere('description_en', 'like', "%{$query}%")
              ->orWhereHas('user', function ($q2) use ($query) {
                  $q2->where('name', 'like', "%{$query}%");
              });
        });

    // ✅ إذا المستخدم مسجّل دخول، نستبعد الحسابات المحظورة أو الخاصة
    if ($authUser) {
        $blockedIds = collect()
            ->merge($authUser->blockedUsers()->pluck('blocked_id'))
            ->merge($authUser->blockedBy()->pluck('blocker_id'))
            ->unique()
            ->toArray();

        $postsQuery->whereNotIn('user_id', $blockedIds);

        $postsQuery->whereHas('user', function ($q) use ($authUser) {
            $q->where('is_private', false)
              ->orWhereIn('id', function ($sub) use ($authUser) {
                  $sub->select('followed_id')
                      ->from('follows')
                      ->where('follower_id', $authUser->id);
              })
              ->orWhere('id', $authUser->id); // منشورات المستخدم نفسه دائمًا تظهر
        });
    } else {
        // 🔒 للزوار فقط الحسابات العامة
        $postsQuery->whereHas('user', function ($q) {
            $q->where('is_private', false);
        });
    }

    $posts = $postsQuery->latest()->paginate(20);

    // ✅ دعم AJAX
    if ($request->ajax()) {
        return view('partials.results', compact('posts'))->render();
    }


    $recommendedUsers = collect();

    if ($authUser) {
        $recommendedUsers = $recommendationService->suggestUsers($authUser, 10); 
    }

    return view('welcome', compact('posts' , 'recommendedUsers'));
}





public function likesPage(Post $post)
{
    return view('Posts.likes', compact('post'));
}

}

























