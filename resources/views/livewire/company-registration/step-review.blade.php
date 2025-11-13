{{-- resources/views/livewire/company-registration/step-review.blade.php --}}

<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
        Review Your Submission
    </h2>

    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
        Please review all information before submitting. You can go back to any step to make changes.
    </p>

    {{-- Basic Info Summary --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-semibold text-gray-900 dark:text-white">Basic Information</h3>
            <button type="button" wire:click="goToStep(1)" class="text-blue-600 hover:underline text-sm">Edit</button>
        </div>
        <div class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
            <p><strong>Company:</strong> {{ $company_name }}</p>
            <p><strong>Address:</strong> {{ $physical_address }}</p>
            <p><strong>Email:</strong> {{ $email }}</p>
            <p><strong>Phone:</strong> {{ $phone }}</p>
            @if($website)
                <p><strong>Website:</strong> {{ $website }}</p>
            @endif
        </div>
    </div>

    {{-- Directors Summary --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-semibold text-gray-900 dark:text-white">Directors ({{ count($directors) }})</h3>
            <button type="button" wire:click="goToStep(2)" class="text-blue-600 hover:underline text-sm">Edit</button>
        </div>
        <ul class="list-disc list-inside text-sm text-gray-700 dark:text-gray-300">
            @foreach($directors as $director)
                <li>{{ $director['name'] }} @if($director['position']) - {{ $director['position'] }} @endif</li>
            @endforeach
        </ul>
    </div>

    {{-- Documents Summary --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-semibold text-gray-900 dark:text-white">Documents</h3>
            <button type="button" wire:click="goToStep(3)" class="text-blue-600 hover:underline text-sm">Edit</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
            <p class="flex items-center">
                <span class="{{ $certificate_of_incorporation ? 'text-green-600' : 'text-red-600' }}">
                    {{ $certificate_of_incorporation ? '✓' : '✗' }}
                </span>
                <span class="ml-2 text-gray-700 dark:text-gray-300">Certificate of Incorporation</span>
            </p>
            <p class="flex items-center">
                <span class="{{ $rental_agreement_or_title_deed ? 'text-green-600' : 'text-red-600' }}">
                    {{ $rental_agreement_or_title_deed ? '✓' : '✗' }}
                </span>
                <span class="ml-2 text-gray-700 dark:text-gray-300">Rental Agreement / Title Deed</span>
            </p>
            <p class="flex items-center">
                <span class="{{ $trading_license ? 'text-green-600' : 'text-red-600' }}">
                    {{ $trading_license ? '✓' : '✗' }}
                </span>
                <span class="ml-2 text-gray-700 dark:text-gray-300">Trading License</span>
            </p>
            <p class="flex items-center">
                <span class="{{ $memorandum_and_articles ? 'text-green-600' : 'text-red-600' }}">
                    {{ $memorandum_and_articles ? '✓' : '✗' }}
                </span>
                <span class="ml-2 text-gray-700 dark:text-gray-300">Memorandum & Articles</span>
            </p>
            <p class="flex items-center">
                <span class="{{ $ura_tin_certificate ? 'text-green-600' : 'text-red-600' }}">
                    {{ $ura_tin_certificate ? '✓' : '✗' }}
                </span>
                <span class="ml-2 text-gray-700 dark:text-gray-300">URA TIN Certificate</span>
            </p>
            <p class="flex items-center">
                <span class="{{ $utb_license ? 'text-green-600' : 'text-red-600' }}">
                    {{ $utb_license ? '✓' : '✗' }}
                </span>
                <span class="ml-2 text-gray-700 dark:text-gray-300">UTB License</span>
            </p>
        </div>
    </div>

    {{-- CVs Summary --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-semibold text-gray-900 dark:text-white">Staff CVs</h3>
            <button type="button" wire:click="goToStep(4)" class="text-blue-600 hover:underline text-sm">Edit</button>
        </div>
        <p class="text-sm text-gray-700 dark:text-gray-300">
            {{ $staff_cvs ? count($staff_cvs) : 0 }} CV(s) uploaded
            <span class="{{ ($staff_cvs && count($staff_cvs) >= 2) ? 'text-green-600' : 'text-red-600' }}">
                (Minimum 2 required)
            </span>
        </p>
    </div>

    {{-- Photos Summary --}}
    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-semibold text-gray-900 dark:text-white">Photos</h3>
        </div>
        <div class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
            <p>
                <button type="button" wire:click="goToStep(5)" class="text-blue-600 hover:underline">
                    Office Photos:
                </button>
                {{ $office_photos ? count($office_photos) : 0 }} uploaded
            </p>
            <p>
                <button type="button" wire:click="goToStep(6)" class="text-blue-600 hover:underline">
                    Signage Photos:
                </button>
                {{ $signage_photos ? count($signage_photos) : 0 }} uploaded
            </p>
        </div>
    </div>

    {{-- Terms & Conditions --}}
    <div class="p-4 border-2 border-yellow-400 bg-yellow-50 dark:bg-yellow-900 rounded-lg">
        <h3 class="font-semibold text-yellow-800 dark:text-yellow-200 mb-2">
            ⚠️ Before You Submit
        </h3>
        <ul class="list-disc list-inside text-sm text-yellow-700 dark:text-yellow-300 space-y-1">
            <li>All information provided is accurate and truthful</li>
            <li>All uploaded documents are valid and up-to-date</li>
            <li>Your application will be reviewed by our admin team</li>
            <li>You will be notified via email once your company is approved or if additional information is needed</li>
        </ul>
    </div>
</div>