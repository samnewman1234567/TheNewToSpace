<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;


class UserController extends Controller
{


    public function dashboardIndex()
{
   
    // 📤 عرض البيانات
    return view('Users.usersD');
}





    function show($id)
    {

        $user = User::withCount(['posts', 'comments', 'followersUsers', 'followingUsers'])->findOrFail($id);
        return view("Users.show", ["user" => $user]);
    }

   
    public function delete($id)
{
    $user = User::findOrFail($id);

    // الحذف من المسار الموحد الجديد avatars داخل قرص public
    if ($user->profile_image && Storage::disk('public')->exists('avatars/' . $user->profile_image)) {
        Storage::disk('public')->delete('avatars/' . $user->profile_image);
    }

    $user->delete();

    return redirect()->route('dashboard.users')->with("message", "Deleted successfully");
}


    function create()
    {
        return view("Users.create");
    }

    function store(Request $request)
    {
        $user = new User();


        $validated = $request->validate([
            'id' => 'required|unique:users|max:11',
            'profile_image' => 'required|max:2048|mimes:jpg,jpeg,png,webp',
            'name' => 'required',
            'username' => 'required|unique:users|alpha_dash|max:50',
            'email' => 'required',
            'password' => 'required',
            // الحقول الجديدة
           'phone' => 'required|unique:users,phone|max:20', // استلام الرقم من الحقل المخفي full_phone
           'country' => 'required|string|max:100',
        ]);

       if ($request->hasFile("profile_image")) {
             $image = $request->file("profile_image");
    
              // 1. حذف الصورة القديمة إذا وجدت (للحفاظ على مساحة السيرفر)
              if ($user->profile_image && Storage::disk('public')->exists('avatars/' . $user->profile_image)) {
               Storage::disk('public')->delete('avatars/' . $user->profile_image);
             }

                // 2. تجهيز الاسم الجديد بصيغة webp
               $imageName = time() . "_" . rand(1, 100000) . ".webp";

               // 3. معالجة الصورة (تصغير + ضغط) باستخدام V3
               $processedImage = Image::read($image)
              ->cover(300, 300) // جعلها مربعة 300x300 بكسل
              ->toWebp(75);     // تحويلها لـ WebP بجودة 75%

              // 4. التخزين في الـ Disk
              Storage::disk('public')->put('avatars/' . $imageName, (string) $processedImage);

       } else {
             // إذا لم يرفع صورة جديدة، نُبقي على الصورة الحالية
             $imageName = $user->profile_image;
        }

        User::create([

            'id' => $request->id,
            'username' => $request->username,
            'profile_image' => $imageName,
            'name' => $request->name,
            'email' => $request->email,
            // حفظ الحقول الجديدة
           'phone' => $request->phone,   // القيمة القادمة من الحقل المخفي full_phone المسمى "phone" في الـ blade
           'country' => $request->country,
            'password' => bcrypt($request->password), // ضروري جداً تشفير كلمة المرور
            'status' => $request->status,
            'role' => $request->role,
        ]);

        Cache::forget('general_users_list');

        return redirect()->route("dashboard.users")->with("message", "Created successfully");
    }


    function edit($id)
    {

        $user = User::FindOrFail($id);
        return view("Users.edit", ["user" => $user]);
    }



    public function update(Request $request)
{
    $old_id = $request->old_id;
    $user = User::findOrFail($old_id);

    $validated = $request->validate([
        'id' => [
            'required',
            Rule::unique('users')->ignore($old_id),
        ],
        'username' => [
        'required',
        'alpha_dash',
        'max:50',
        Rule::unique('users')->ignore($old_id),
    ],
    'phone' => [
        'required',
        'max:20',
        Rule::unique('users')->ignore($old_id), // استثناء رقم الهاتف الحالي للمستخدم
    ],
        'profile_image' => 'nullable|max:2048|mimes:jpg,jpeg,png,webp',
        'name' => 'required',
        'email' => 'required',
        'password' => 'required',
    ]);

  
    // 1. التعامل مع الصورة الجديدة
  
    // 1. التعامل مع الصورة الجديدة
if ($request->hasFile('profile_image')) {
    
    // حذف الصورة القديمة
    if ($user->profile_image && Storage::disk('public')->exists('avatars/' . $user->profile_image)) {
        Storage::disk('public')->delete('avatars/' . $user->profile_image);
    }

    $image = $request->file('profile_image');
    // سنستخدم صيغة webp لأنها أخف بنسبة 30% من png/jpg بنفس الجودة
    $imageName = time() . "_" . rand(1, 100000) . ".webp";
    
    // معالجة الصورة باستخدام Intervention Image
    // ملاحظة: الإصدار 3 يستخدم read()، الإصدار 2 يستخدم make()
    $img = Image::read($image); 

    // 1. قص الصورة وتصغيرها لتصبح مربعة تماماً (مثالية للبروفايل)
    $img->cover(400, 400); 

    // 2. ضغط الصورة وحفظها بصيغة webp
    $encoded = $img->toWebp(75); // الجودة 75% ممتازة جداً وغير ملحوظة للعين

    // 3. حفظ الصورة المعالجة في السيرفر
    Storage::disk('public')->put('avatars/' . $imageName, $encoded);
    
} else {
    $imageName = $user->profile_image;
}

   // 1. تجهيز البيانات الأساسية
$data = [
    "id"       => $request->id,
    "username" => $request->username, // لا تنسَ تحديث الـ username أيضاً
    "name"     => $request->name,
    "email"    => $request->email,
    "phone"    => $request->phone,    // القيمة القادمة من الحقل المخفي
    "country"  => $request->country,  // القيمة القادمة من الحقل المخفي
    "status"   => $request->status,
    "role"     => $request->role,
];

// 2. تحديث الصورة فقط إذا تم رفع واحدة جديدة
if (isset($imageName)) {
    $data["profile_image"] = $imageName;
}

// 3. تحديث كلمة المرور فقط إذا قام الإدمن بإدخال قيمة جديدة
if ($request->filled('password')) {
    $data["password"] = bcrypt($request->password);
}

// 4. تنفيذ التحديث
$user->update($data);

    return redirect()->route("dashboard.users")->with("message", "Updated successfully");
}
  

















    

    

   



    public function updatePrivacy(Request $request)
    {
        $request->validate([
            'is_private' => 'nullable|boolean',
        ]);

        $user = auth()->user();
        $user->is_private = $request->boolean('is_private');
        $user->save();

        return back()->with('success', 'تم تحديث إعدادات الخصوصية بنجاح!');
    }




    // Comment privacy

    public function updateCommentPrivacy(Request $request)
    {
        $request->validate([
            'comment_privacy' => 'required|in:everyone,followers_only,following_each_other,nobody',
        ]);

        $user =auth()->user();
        $user->comment_privacy = $request->comment_privacy;
        $user->save();

        return back()->with('success', 'Comment privacy updated successfully.');

    }
}
