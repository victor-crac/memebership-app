<?php



namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Http\Controllers\CompanyController;

class CompanyRegistration extends Component
{
    use WithFileUploads;
    
    // Step Management
    public $currentStep = 1;
    public $totalSteps = 7;
    
    // Step 1: Basic Info
    public $company_name;
    public $description;
    public $physical_address;
    public $website;
    public $email;
    public $phone;
    
    // Step 2: Directors
    public $directors = [
        ['name' => '', 'position' => '', 'email' => '', 'phone' => '']
    ];
    
    // Step 3-6: Documents
    public $certificate_of_incorporation;
    public $rental_agreement_or_title_deed;
    public $trading_license;
    public $staff_cvs = [];
    public $memorandum_and_articles;
    public $office_photos = [];
    public $signage_photos = [];
    public $workers_compensation; // optional
    public $ura_tin_certificate;
    public $utb_license;
    
    // Upload Progress
    public $uploadProgress = 0;
    
    protected $rules = [
        // Step 1
        'company_name' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'physical_address' => 'required|string|max:500',
        'website' => 'nullable|url',
        'email' => 'required|email',
        'phone' => 'required|string|max:20',
        
        // Step 2
        'directors.*.name' => 'required|string|max:255',
        'directors.*.position' => 'nullable|string|max:100',
        'directors.*.email' => 'nullable|email',
        'directors.*.phone' => 'nullable|string|max:20',
        
        // Step 3-6
        'certificate_of_incorporation' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'rental_agreement_or_title_deed' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'trading_license' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'staff_cvs.*' => 'required|file|mimes:pdf|max:5120',
        'memorandum_and_articles' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'office_photos.*' => 'required|image|max:5120',
        'signage_photos.*' => 'required|image|max:5120',
        'workers_compensation' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'ura_tin_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'utb_license' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ];
    
    public function mount()
    {
        // Pre-fill user email if available
        $this->email = auth()->user()->email;
    }
    
    // Director Management
    public function addDirector()
    {
        $this->directors[] = ['name' => '', 'position' => '', 'email' => '', 'phone' => ''];
    }
    
    public function removeDirector($index)
    {
        unset($this->directors[$index]);
        $this->directors = array_values($this->directors);
    }
    
    // Step Navigation
    public function nextStep()
    {
        $this->validateCurrentStep();
        $this->currentStep++;
    }
    
    public function previousStep()
    {
        $this->currentStep--;
    }
    
    public function goToStep($step)
    {
        if ($step <= $this->currentStep) {
            $this->currentStep = $step;
        }
    }
    
    private function validateCurrentStep()
    {
        $rules = [];
        
        switch ($this->currentStep) {
            case 1:
                $rules = [
                    'company_name' => 'required|string|max:255',
                    'description' => 'nullable|string|max:1000',
                    'physical_address' => 'required|string|max:500',
                    'website' => 'nullable|url',
                    'email' => 'required|email',
                    'phone' => 'required|string|max:20',
                ];
                break;
                
            case 2:
                $rules = [
                    'directors.*.name' => 'required|string|max:255',
                    'directors.*.position' => 'nullable|string|max:100',
                    'directors.*.email' => 'nullable|email',
                    'directors.*.phone' => 'nullable|string|max:20',
                ];
                break;
                
            case 3:
                $rules = [
                    'certificate_of_incorporation' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                    'rental_agreement_or_title_deed' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                    'trading_license' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                    'memorandum_and_articles' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                    'ura_tin_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                    'utb_license' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                ];
                break;
                
            case 4:
                $rules = [
                    'staff_cvs' => 'required|array|min:2',
                    'staff_cvs.*' => 'required|file|mimes:pdf|max:5120',
                ];
                break;
                
            case 5:
                $rules = [
                    'office_photos' => 'required|array|min:1',
                    'office_photos.*' => 'required|image|max:5120',
                ];
                break;
                
            case 6:
                $rules = [
                    'signage_photos' => 'required|array|min:1',
                    'signage_photos.*' => 'required|image|max:5120',
                ];
                break;
        }
        
        $this->validate($rules);
    }
    
    public function submit()
    {
        // Final validation
        $this->validate();
        

        $documents = array_filter([
        'certificate_of_incorporation' => $this->certificate_of_incorporation,
        'rental_agreement_or_title_deed' => $this->rental_agreement_or_title_deed,
        'trading_license' => $this->trading_license,
        'staff_cv' => $this->staff_cvs,
        'memorandum_and_articles' => $this->memorandum_and_articles,
        'office_photo' => $this->office_photos,
        'signage_photo' => $this->signage_photos,
        'workers_compensation' => $this->workers_compensation,
        'ura_tin_certificate' => $this->ura_tin_certificate,
        'utb_license' => $this->utb_license,
    ], function($value) {
        return $value !== null; // Remove null values
    });
        // Prepare data for controller
        $data = [
            'company_name' => $this->company_name,
            'description' => $this->description,
            'physical_address' => $this->physical_address,
            'website' => $this->website,
            'email' => $this->email,
            'phone' => $this->phone,
            'directors' => $this->directors,
        ];
        
        // Call controller to process
        $result = app(CompanyController::class)->store($data);
        
        if ($result['success']) {
            session()->flash('success', 'Company registration submitted successfully!');
            return redirect()->route('company.pending');
        } else {
            session()->flash('error', 'Failed to submit company registration: ' . $result['error']);
        }
    }
    
    public function render()
    {
        return view('livewire.company-registration');
    }
}
