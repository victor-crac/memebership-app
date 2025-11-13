{{-- resources/views/livewire/company-registration/step-office-photos.blade.php --}}

<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
        Office Photos
    </h2>

    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
        Upload photos of your office premises. At least 1 photo required. (JPG, PNG - Max 5MB each)
    </p>

    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Office Photos <span class="text-red-500">*</span>
        </label>
        <input type="file" wire:model="office_photos" multiple
            accept="image/jpeg,image/png,image/jpg"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="office_photos" class="text-blue-600 text-sm mt-2">
            Uploading photos...
        </div>
        
        @if ($office_photos && count($office_photos) > 0)
            <div class="mt-4">
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Preview ({{ count($office_photos) }} photos):
                </p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($office_photos as $photo)
                        <div class="relative">
                            <img src="{{ $photo->temporaryUrl() }}" 
                                 class="w-full h-32 object-cover rounded-lg border border-gray-300">
                            <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white text-xs p-1 rounded-b-lg">
                                {{ $photo->getClientOriginalName() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        @error('office_photos')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
        
        @error('office_photos.*')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>