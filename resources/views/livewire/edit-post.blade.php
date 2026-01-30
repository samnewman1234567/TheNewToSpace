<div>
    <div>
        <form wire:submit.prevent="save" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block font-medium mb-2">Current Images (Click × to remove)</label>
                <div class="flex flex-wrap gap-4 mb-3">
                    @foreach ($post->images as $image)
                        <div class="relative group">
                            <img src="{{ $image->image_url }}" class="w-32 h-32 object-cover rounded shadow-md">
                            <button type="button" wire:click="deleteOldImage({{ $image->id }})"
                                wire:confirm="Are you sure you want to delete this image?"
                                class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-700 shadow-lg">
                                &times;
                            </button>
                        </div>
                    @endforeach
                </div>

                @if ($new_images)
                    <label class="block text-sm text-green-600 mb-2">New images to be added:</label>
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach ($new_images as $new)
                            <img src="{{ $new->temporaryUrl() }}"
                                class="w-20 h-20 object-cover rounded opacity-70 border-2 border-green-500">
                        @endforeach
                    </div>
                @endif

                <input type="file" wire:model="new_images" class="w-full border p-2 rounded" multiple
                    accept="image/*">
                <div wire:loading wire:target="new_images" class="text-blue-500 text-sm mt-1">Uploading preview...</div>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">Title (EN)</label>
                <input type="text" wire:model="title_en" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">Description (EN)</label>
                <textarea wire:model="description_en" rows="4" class="w-full border p-2 rounded"></textarea>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                <span wire:loading.remove wire:target="save">Save Changes</span>
                <span wire:loading wire:target="save">
                    <i class="fas fa-spinner fa-spin"></i> Processing & Compressing...
                </span>
            </button>
        </form>
    </div>
</div>
