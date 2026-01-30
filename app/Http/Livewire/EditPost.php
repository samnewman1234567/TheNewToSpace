<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class EditPost extends Component
{
    use WithFileUploads;

    public $post;
    public $title_en;
    public $description_en;
    public $new_images = []; // للصور الجديدة التي سيتم اختيارها

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->title_en = $post->title_en;
        $this->description_en = $post->description_en;
    }

    // حذف صورة واحدة موجودة مسبقاً
    public function deleteOldImage($imageId)
    {
        $image = PostImage::find($imageId);
        if ($image) {
            if (Storage::disk('public')->exists('posts/' . $image->image)) {
                Storage::disk('public')->delete('posts/' . $image->image);
            }
            $image->delete();
            $this->post->load('images'); // إعادة تحميل العلاقة لتحديث الواجهة
        }
    }

    public function save()
    {
        $this->validate([
            'title_en' => 'required|string',
            'description_en' => 'required|string',
            'new_images.*' => 'image|max:2048', // 2MB كحد أقصى
        ]);

        $this->post->update([
            'title_en' => $this->title_en,
            'description_en' => $this->description_en,
        ]);

        // معالجة الصور الجديدة
        if ($this->new_images) {
            foreach ($this->new_images as $imageFile) {
                $imageName = time() . "_" . uniqid() . ".webp";
                
                // ضغط وتحويل للصيغة الموفرة
                $img = Image::read($imageFile);
                $img->scale(width: 1200);
                $encoded = $img->toWebp(75);

                Storage::disk('public')->put('posts/' . $imageName, (string) $encoded);

                $this->post->images()->create(['image' => $imageName]);
            }
        }

        // عند إضافة منشور جديد أو مشاركة جديدة
       Cache::forget("user_profile_" . auth()->id() . "_tab_posts");
       Cache::forget("user_profile_" . auth()->id() . "_tab_shares");
       Cache::forget("user_profile_" . auth()->id() . "_tab_all");

        session()->flash('success', 'Post updated successfully.');
        return redirect()->route('profile.show', $this->post->user->username); // أو المسار الذي تفضله
    }

    public function render()
    {
        return view('livewire.edit-post');
    }
}