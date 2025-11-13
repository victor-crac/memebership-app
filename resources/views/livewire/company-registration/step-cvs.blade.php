{{-- resources/views/livewire/company-registration/step-cvs.blade.php --}}

<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
        Staff CVs
    </h2>

    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
        Upload at least 2 CVs of qualified staff members. Only PDF files accepted (Max 5MB each)
    </p>

    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Staff CVs <span class="text-red-500">*</span> (Minimum 2 required)
        </label>
        <input type="file" wire:model="staff_cvs" multiple
            accept=".pdf"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="staff_cvs" class="text-blue-600 text-sm mt-2">
            Uploading CVs...
        </div>
        
        @if ($staff_cvs && count($staff_cvs) > 0)
            <div class="mt-4 space-y-2">
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                    Uploaded CVs ({{ count($staff_cvs) }}):
                </p>
                @foreach ($staff_cvs as $index => $cv)
                    <div class="flex items-center justify-between p-2 bg-green-50 dark:bg-green-900 rounded">
                        <span class="text-sm text-green-700 dark:text-green-300">
                            ✓ {{ $cv->getClientOriginalName() }}
                        </span>
                        <span class="text-xs text-gray-600 dark:text-gray-400">
                            {{ number_format($cv->getSize() / 1024, 2) }} KB
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
        
        @error('staff_cvs')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
        
        @error('staff_cvs.*')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
        <p class="text-sm text-blue-800 dark:text-blue-200">
            <strong>Tip:</strong> You can select multiple PDF files at once by holding Ctrl (Windows) or Cmd (Mac) while clicking files.
        </p>
    </div>
</div>