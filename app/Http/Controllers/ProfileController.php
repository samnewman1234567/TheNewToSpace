<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;


class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        Cache::forget('general_explore_list');
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }


    // Update Bio

    public function updateBio(Request $request)
    {
        $request->validate([

            'bio' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $user->bio = $request->bio;
        $user->save();

        return redirect()->back()->with('success', 'Your bio has been updated successfully!');
    }



    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Cache::forget('general_explore_list');

        return Redirect::to('/');
    }




   public function show(User $user)
{
    $authUser = Auth::user();

    if (!$authUser) {
        return redirect()->route('login');
    }

    // منع التفاعل في حالة وجود حالة حظر
    if ($authUser->hasBlocked($user->id) || $authUser->isBlockedBy($user->id)) {
        return response()->view('errors.blocked', ['user' => $user]);
    }

  

    // تحميل عدادات
    $user->loadCount(['posts', 'followersUsers', 'followingUsers'])
        ->load(['followersUsers', 'followingUsers']);

    return view('profile.profilepage', [
        'user' => $user,
        'isOwner' => $authUser->id === $user->id,
    ]);
}




// صفحة المتابعين
public function followersPage(User $user) // نمرر موديل User هنا مباشرة
{

    return view('followers.index', compact('user'));
}


// صفحة المتابعون
public function followingPage(User $user) // لارفيل سيبحث بالـ username تلقائياً هنا
{
   
    return view('following.index', compact('user'));
}






  
    public function updateImage(Request $request, User $user)
{
    if (Auth::id() !== $user->id) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
    'profile_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
  ]);

  $image = $request->file('profile_image');
  // سنستخدم امتداد webp لأنه الأفضل حالياً في الضغط
  $imageName = time() . '_' . uniqid() . '.webp';

  // --- منطق الـ Resize والضغط باستخدام Intervention V3 ---
  $img = Image::read($image);

  // ميزة scale في V3 تقوم بتصغير الصورة فقط إذا كانت أكبر من المقاس المحدد
  // مع الحفاظ على التناسب (Aspect Ratio) تلقائياً
  $img->scale(width: 600, height: 600); 

  // تحويل الصورة لـ WebP مع ضغط الجودة لـ 80% (توازن مثالي بين الحجم والجودة)
  $encoded = $img->toWebp(80);

  // حفظ الصورة مباشرة باستخدام Storage (أكثر أماناً من mkdir اليدوي)
  Storage::disk('public')->put('avatars/' . $imageName, (string) $encoded);

  // --- حذف الصورة القديمة بأمان ---
  $defaultImages = ['Default_pfp.svg.png', 'default.png', 'user.png']; 

  if ($user->profile_image && !in_array($user->profile_image, $defaultImages)) {
      // نستخدم التابع الموحد للحذف
     if (Storage::disk('public')->exists('avatars/' . $user->profile_image)) {
         Storage::disk('public')->delete('avatars/' . $user->profile_image);
     }
  }

  // تحديث قاعدة البيانات
  $user->profile_image = $imageName;
  $user->save();

  // تنظيف الكاش
  Cache::forget('general_explore_list');

return back()->with('success', 'Profile image updated successfully.');
   
}





public function deleteImage(User $user)
{
    // التأكد من أن المستخدم يحذف صورته هو فقط
    if (Auth::id() !== $user->id) {
        abort(403, 'Unauthorized');
    }

    // اسم الصورة الافتراضية
    $defaultImage = 'Default_pfp.svg.png';

    // 1. التحقق من وجود صورة حالية وأنها ليست الصورة الافتراضية
    if ($user->profile_image && $user->profile_image !== $defaultImage) {
        
        $filePath = 'avatars/' . $user->profile_image;

        // 2. حذف الملف الفعلي من storage/app/public/avatars
        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }

    // 3. إعادة تعيين الصورة إلى الافتراضية في قاعدة البيانات
    $user->profile_image = $defaultImage;
    $user->save();

    Cache::forget('general_explore_list');
    return back()->with('success', 'Profile image deleted successfully.');
}


   
}










