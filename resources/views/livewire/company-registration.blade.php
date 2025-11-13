{{-- resources/views/livewire/company-registration.blade.php --}}

<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                Company Registration
            </h1>
            <p class="text-gray-600 dark:text-gray-400">
                Please complete all steps to register your company for membership approval.
            </p>
        </div>

        {{-- Progress Bar --}}
        <div class="mb-8">
            <div class="flex justify-between items-center mb-4">
                @for ($i = 1; $i <= $totalSteps; $i++)
                    <div class="flex flex-col items-center flex-1">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-semibold
                            {{ $currentStep >= $i ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                            {{ $i }}
                        </div>
                        <span class="text-xs mt-2 text-center
                            {{ $currentStep >= $i ? 'text-blue-600 font-semibold' : 'text-gray-500' }}">
                            @switch($i)
                                @case(1) Basic Info @break
                                @case(2) Directors @break
                                @case(3) Documents @break
                                @case(4) Staff CVs @break
                                @case(5) Office Photos @break
                                @case(6) Signage Photos @break
                                @case(7) Review @break
                            @endswitch
                        </span>
                    </div>
                    @if ($i < $totalSteps)
                        <div class="flex-1 h-1 mx-2
                            {{ $currentStep > $i ? 'bg-blue-600' : 'bg-gray-300' }}">
                        </div>
                    @endif
                @endfor
            </div>
            
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                     style="width: {{ ($currentStep / $totalSteps) * 100 }}%">
                </div>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-center">
                Step {{ $currentStep }} of {{ $totalSteps }} ({{ round(($currentStep / $totalSteps) * 100) }}% Complete)
            </p>
        </div>

        {{-- Form Steps --}}
        <form wire:submit.prevent="submit">
            
            {{-- Step 1: Basic Information --}}
            @if ($currentStep === 1)
                @include('livewire.company-registration.step-basic-info')
            @endif

            {{-- Step 2: Directors --}}
            @if ($currentStep === 2)
                @include('livewire.company-registration.step-directors')
            @endif

            {{-- Step 3: Required Documents --}}
            @if ($currentStep === 3)
                @include('livewire.company-registration.step-documents')
            @endif

            {{-- Step 4: Staff CVs --}}
            @if ($currentStep === 4)
                @include('livewire.company-registration.step-cvs')
            @endif

            {{-- Step 5: Office Photos --}}
            @if ($currentStep === 5)
                @include('livewire.company-registration.step-office-photos')
            @endif

            {{-- Step 6: Signage Photos --}}
            @if ($currentStep === 6)
                @include('livewire.company-registration.step-signage-photos')
            @endif

            {{-- Step 7: Review & Submit --}}
            @if ($currentStep === 7)
                @include('livewire.company-registration.step-review')
            @endif

            {{-- Navigation Buttons --}}
            <div class="flex justify-between mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                @if ($currentStep > 1)
                    <button type="button" wire:click="previousStep"
                        class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-semibold transition">
                        Previous
                    </button>
                @else
                    <div></div>
                @endif

                @if ($currentStep < $totalSteps)
                    <button type="button" wire:click="nextStep"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                        Next Step
                    </button>
                @else
                    <button type="submit"
                        class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition"
                        wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">Submit for Approval</span>
                        <span wire:loading wire:target="submit">Submitting...</span>
                    </button>
                @endif
            </div>

        </form>

    </div>
</div>