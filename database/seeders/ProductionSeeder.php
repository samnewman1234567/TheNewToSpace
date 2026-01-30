<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ProductionSeeder extends Seeder
{
    public function run()
    {
        // 1. تعطيل فحص القيود لضمان تصفير الجداول بنجاح
        Schema::disableForeignKeyConstraints();

        // 2. إنشاء حساب المؤسس (Founder)
        $founder = User::create([
            'name'              => 'Mohamed Osama', // ضع اسمك هنا
            'email'             => 'sam@gmail.com',
            'password'          => Hash::make('TheFounderOfToSpaceSocialNetWork'), // تأكد من تغييرها لاحقاً
            'profile_image'     => 'ToSpace Logo.png', // المسار: public/img/users/
            'status'            => '1',
            'role'              => 'admin',
            'comment_privacy'   => 'everyone',
            'is_private'        => false,
            'bio'               => 'Welcome to ToSpace. The journey begins here.',
            'is_banned'         => false,
            'is_founder'        => true,
        ]);

        // 3. إنشاء أول منشور ترحيبي
        // تركنا الحقول (post_image, title_ar, description_ar, category_id) فارغة كما طلبت
        $welcomePost = Post::create([
            'user_id'           => $founder->id,
            'title_en'          => 'Welcome to ToSpace!',
            'description_en'    => 'The official launch of ToSpace. Share your moments now.',
            'title_ar'          => null,
            'description_ar'    => null,
            'post_image'        => null,
            'category_id'       => null,
            'status'            => '1',
            'comments_disabled' => false,
        ]);

        // 4. إضافة صورة المنشور في الجدول المخصص لها (post_images)
        // المسار الفيزيائي للصورة يجب أن يكون في: public/img/posts/welcome.png
        PostImage::create([
            'post_id' => $welcomePost->id,
            'image'   => 'welcome.png', 
        ]);

        Schema::enableForeignKeyConstraints();
    }
}