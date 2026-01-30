<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Story;
use Illuminate\Support\Facades\Storage;

class DeleteExpiredStories extends Command
{
    protected $signature = 'stories:cleanup';
    protected $description = 'Delete expired stories permanently';

    public function handle()
    {
        $expiredStories = Story::where('expires_at', '<=', now())->get();

        foreach ($expiredStories as $story) {
            // نحذف الملف من الـ storage
            if ($story->media && Storage::disk('public')->exists($story->media)) {
                Storage::disk('public')->delete($story->media);
            }

            // نحذف من القاعدة
            $story->delete();
        }

        $this->info('Expired stories deleted successfully!');
    }
}
