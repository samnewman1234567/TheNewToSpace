<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\PostImage;

class MovePostImagesSeeder extends Seeder
{
    public function run()
    {
        $posts = Post::all();

        foreach ($posts as $post) {
            // لو عنده صورة قديمة ومالوش صور في الجدول الجديد
            if ($post->post_image && $post->images()->count() == 0) {
                PostImage::create([
                    'post_id' => $post->id,
                    'image'   => $post->post_image,
                ]);
            }
        }
    }
}
