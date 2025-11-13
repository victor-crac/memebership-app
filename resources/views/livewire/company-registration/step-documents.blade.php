{{-- resources/views/livewire/company-registration/step-documents.blade.php --}}

<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
        Required Documents
    </h2>

    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
        Upload all required documents. Accepted formats: PDF, JPG, PNG (Max 5MB each)
    </p>

    {{-- Certificate of Incorporation --}}
    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Certificate of Incorporation <span class="text-red-500">*</span>
        </label>
        <input type="file" wire:model="certificate_of_incorporation"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="certificate_of_incorporation" class="text-blue-600 text-sm mt-2">
            Uploading...
        </div>
        
        @if ($certificate_of_incorporation)
            <p class="text-green-600 text-sm mt-2">✓ File uploaded: {{ $certificate_of_incorporation->getClientOriginalName() }}</p>
        @endif
        
        @error('certificate_of_incorporation')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Rental Agreement / Title Deed --}}
    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Rental Agreement / Title Deed <span class="text-red-500">*</span>
        </label>
        <input type="file" wire:model="rental_agreement_or_title_deed"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="rental_agreement_or_title_deed" class="text-blue-600 text-sm mt-2">
            Uploading...
        </div>
        
        @if ($rental_agreement_or_title_deed)
            <p class="text-green-600 text-sm mt-2">✓ File uploaded: {{ $rental_agreement_or_title_deed->getClientOriginalName() }}</p>
        @endif
        
        @error('rental_agreement_or_title_deed')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Trading License --}}
    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Trading License <span class="text-red-500">*</span>
        </label>
        <input type="file" wire:model="trading_license"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="trading_license" class="text-blue-600 text-sm mt-2">
            Uploading...
        </div>
        
        @if ($trading_license)
            <p class="text-green-600 text-sm mt-2">✓ File uploaded: {{ $trading_license->getClientOriginalName() }}</p>
        @endif
        
        @error('trading_license')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Memorandum & Articles of Association --}}
    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Memorandum & Articles of Association <span class="text-red-500">*</span>
        </label>
        <input type="file" wire:model="memorandum_and_articles"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="memorandum_and_articles" class="text-blue-600 text-sm mt-2">
            Uploading...
        </div>
        
        @if ($memorandum_and_articles)
            <p class="text-green-600 text-sm mt-2">✓ File uploaded: {{ $memorandum_and_articles->getClientOriginalName() }}</p>
        @endif
        
        @error('memorandum_and_articles')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- URA TIN Certificate --}}
    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            URA TIN Certificate <span class="text-red-500">*</span>
        </label>
        <input type="file" wire:model="ura_tin_certificate"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="ura_tin_certificate" class="text-blue-600 text-sm mt-2">
            Uploading...
        </div>
        
        @if ($ura_tin_certificate)
            <p class="text-green-600 text-sm mt-2">✓ File uploaded: {{ $ura_tin_certificate->getClientOriginalName() }}</p>
        @endif
        
        @error('ura_tin_certificate')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- UTB License --}}
    <div class="p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Uganda Tourism Board (UTB) License <span class="text-red-500">*</span>
        </label>
        <input type="file" wire:model="utb_license"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
        
        <div wire:loading wire:target="utb_license" class="text-blue-600 text-sm mt-2">
            Uploading...
        </div>
        
        @if ($utb_license)
            <p class="text-green-600 text-sm mt-2">✓ File uploaded: {{ $utb_license->getClientOriginalName() }}</p>
        @endif
        
        @error('utb_license')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Workers' Compensation (Optional) --}}
    <div class="p-4 border border-dashed border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Workers' Compensation (Optional)
        </label>
        <input type="file" wire:model="workers_compensation"
            accept=".pdf,.jpg,.jpeg,.png"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-600 dark:text-white">
        
        <div wire:loading wire:target="workers_compensation" class="text-blue-600 text-sm mt-2">
            Uploading...
        </div>
        
        @if ($workers_compensation)
            <p class="text-green-600 text-sm mt-2">✓ File uploaded: {{ $workers_compensation->getClientOriginalName() }}</p>
        @endif
        
        @error('workers_compensation')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>