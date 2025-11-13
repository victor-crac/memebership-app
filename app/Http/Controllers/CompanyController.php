<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyDocument;
use App\Models\CompanyDirector;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Notifications\CompanySubmittedNotification;
use App\Notifications\AdminCompanyPendingNotification;

class CompanyController extends Controller
{
    public function store(array $data)
    {
        Log::info('=== Company Store Method Started ===');
        Log::info('Data received:', $data);
        
        DB::beginTransaction();
        
        try {
            $user = auth()->user();
            Log::info('User ID: ' . $user->id);
            
            // 1. Create Company
            $company = Company::create([
                'user_id' => $user->id,
                'name' => $data['company_name'],
                'description' => $data['description'] ?? null,
                'physical_address' => $data['physical_address'],
                'website' => $data['website'] ?? null,
                'email' => $data['email'],
                'phone' => $data['phone'],
                'status' => Company::STATUS_PENDING,
                'submitted_at' => now(),
            ]);
            
            Log::info('Company created with ID: ' . $company->id);
            
            // 2. Save Directors
            if (isset($data['directors']) && is_array($data['directors'])) {
                foreach ($data['directors'] as $index => $director) {
                    CompanyDirector::create([
                        'company_id' => $company->id,
                        'full_name' => $director['name'] ?? 'Unknown',
                        'position' => $director['position'] ?? null,
                        'email' => $director['email'] ?? null,
                        'phone' => $director['phone'] ?? null,
                        'order' => $index,
                    ]);
                }
                Log::info('Directors saved: ' . count($data['directors']));
            }
            
            // 3. Save Documents
            if (isset($data['documents']) && is_array($data['documents'])) {
                Log::info('Starting document save. Document types: ' . count($data['documents']));
                $this->saveDocuments($company, $data['documents']);
                Log::info('Documents saved successfully');
            }
            
            // 4. Update User Status
            // $user->update([
            //     'status' => User::STATUS_PENDING_COMPANY_APPROVAL,
            // ]);
            
            Log::info('User status updated to: ' . User::STATUS_PENDING_COMPANY_APPROVAL);
            
            DB::commit();
            
            Log::info('Transaction committed successfully');
            
            // 5. Send Notifications (commented out for testing)
            // try {
            //     $user->notify(new CompanySubmittedNotification($company));
            //     
            //     // Notify admins
            //     $admins = User::where('role', User::ROLE_ADMIN)->get();
            //     foreach ($admins as $admin) {
            //         $admin->notify(new AdminCompanyPendingNotification($company));
            //     }
            // } catch (\Exception $e) {
            //     Log::error('Notification error (non-critical): ' . $e->getMessage());
            // }
            
            return [
                'success' => true,
                'company_id' => $company->id,
            ];
            
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('Database Query Exception in company store:');
            Log::error('Message: ' . $e->getMessage());
            Log::error('SQL: ' . $e->getSql());
            
            return [
                'success' => false,
                'error' => 'Database error: ' . $e->getMessage(),
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('General Exception in company store:');
            Log::error('Message: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Clean up any uploaded files
            if (isset($data['documents'])) {
                $this->cleanupFiles($data['documents']);
            }
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    private function saveDocuments(Company $company, array $documents)
    {
        foreach ($documents as $type => $files) {
            Log::info("Processing document type: {$type}");
            
            // Skip null files (optional documents not uploaded)
            if ($files === null) {
                Log::info("Skipping null file for type: {$type}");
                continue;
            }
            
            // Handle multiple files (CVs, photos)
            if (is_array($files)) {
                Log::info("Processing multiple files for {$type}: " . count($files));
                foreach ($files as $index => $file) {
                    if ($file !== null) {
                        $this->saveDocument($company, $type, $file, $index);
                    } else {
                        Log::warning("Null file in array at index {$index} for type {$type}");
                    }
                }
            } else {
                // Single file (certificates, licenses)
                Log::info("Processing single file for {$type}");
                $this->saveDocument($company, $type, $files);
            }
        }
    }
    
    private function saveDocument(Company $company, string $type, $file, int $order = 0)
    {
        // Check if file is valid
        if (!$file || !$file instanceof \Illuminate\Http\UploadedFile) {
            Log::warning("Invalid file object for type: {$type}");
            return;
        }
        
        try {
            Log::info("Saving file: {$file->getClientOriginalName()} for type: {$type}");
            
            // File is already uploaded by Livewire to temp storage
            // We need to move it to permanent storage
            $fileName = time() . '_' . $order . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs(
                "companies/{$company->id}/{$type}",
                $fileName,
                'public'
            );
            
            Log::info("File stored at: {$filePath}");
            
            CompanyDocument::create([
                'company_id' => $company->id,
                'document_type' => $type,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
                'order' => $order,
            ]);
            
            Log::info("Document record created in database for: {$file->getClientOriginalName()}");
            
        } catch (\Exception $e) {
            Log::error("Error saving file {$file->getClientOriginalName()}: " . $e->getMessage());
            throw $e; // Re-throw to trigger rollback
        }
    }
    
    private function cleanupFiles(array $documents)
    {
        foreach ($documents as $files) {
            if ($files === null) {
                continue;
            }
            
            if (is_array($files)) {
                foreach ($files as $file) {
                    if ($file && method_exists($file, 'getRealPath') && file_exists($file->getRealPath())) {
                        @unlink($file->getRealPath());
                    }
                }
            } else {
                if ($files && method_exists($files, 'getRealPath') && file_exists($files->getRealPath())) {
                    @unlink($files->getRealPath());
                }
            }
        }
    }
    
    public function approve(Company $company)
    {
        $company->update([
            'status' => Company::STATUS_ACTIVE,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
            'rejection_reason' => null,
        ]);
        
        // Update user to active
        $company->user->update([
            'status' => User::STATUS_ACTIVE,
        ]);
        
        // Send approval notification
        // $company->user->notify(new \App\Notifications\CompanyApprovedNotification($company));
        
        return back()->with('success', 'Company approved successfully!');
    }
    
    public function reject(Request $request, Company $company)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);
        
        $company->update([
            'status' => Company::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
        ]);
        
        // Send rejection notification
        // $company->user->notify(new \App\Notifications\CompanyRejectedNotification($company, $request->rejection_reason));
        
        return back()->with('success', 'Company rejected.');
    }
}