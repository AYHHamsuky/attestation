<?php

namespace App\Http\Controllers;

use App\Models\Attestation;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAttestationController extends Controller
{
    public function index()
    {
        $attestations = Attestation::with('department')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.attestations.index', compact('attestations'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('admin.attestations-create', ['departments' => $departments]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'attestation_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'attestation_content' => 'nullable|string|min:10',
        ], [
            'department_id.required' => 'Please select a department.',
            'attestation_file.mimes' => 'File must be PDF, DOC, or DOCX.',
            'attestation_file.max' => 'File size cannot exceed 10MB.',
            'attestation_content.min' => 'Attestation content must be at least 10 characters.',
        ]);

        // Ensure at least one attestation method is provided
        if (! $request->hasFile('attestation_file') && empty($validated['attestation_content'])) {
            return back()->withErrors(['attestation' => 'Please upload a file or paste attestation content.'])->withInput();
        }

        $attestationPath = null;
        $attestationData = null;

        // Handle file upload only if a file was actually provided
        if ($request->hasFile('attestation_file')) {
            $file = $request->file('attestation_file');
            
            // Check if file exists and is valid (not just an empty object)
            if ($file && is_object($file) && $file->isValid() && $file->getSize() > 0) {
                try {
                    $extension = strtolower($file->getClientOriginalExtension());
                    $timestamp = now()->format('YmdHis');
                    $random = substr(md5(uniqid()), 0, 8);
                    $filename = "attestation_{$timestamp}_{$random}.{$extension}";
                    
                    if (empty($filename) || empty($extension)) {
                        throw new \Exception('Invalid file format');
                    }
                    
                    // Move file to storage directory
                    $file->move(storage_path('app/public/attestations'), $filename);
                    $attestationPath = 'attestations/' . $filename;
                } catch (\Exception $e) {
                    \Log::error('File upload error: ' . $e->getMessage());
                    return back()->withErrors(['attestation_file' => 'Error uploading file. Please try again.'])->withInput();
                }
            } else {
                // File was submitted but is empty or invalid
                if (!$request->filled('attestation_content')) {
                    return back()->withErrors(['attestation_file' => 'Please upload a valid file or paste content.'])->withInput();
                }
            }
        }

        // Handle pasted content
        if (! empty($validated['attestation_content'])) {
            $attestationData = trim($validated['attestation_content']);
        }

        // Create attestation record
        Attestation::create([
            'department_id' => $validated['department_id'],
            'attestation_file' => $attestationPath,
            'attestation_content' => $attestationData,
            'status' => 'pending',
            'submission_type' => 'admin',
            'first_name' => 'Admin',
            'last_name' => 'Upload',
            'payroll_id' => 'ADMIN-'.date('YmdHis'),
            'designation' => 'System',
            'work_location' => 'System',
            'email' => 'admin@system.local',
            'phone_no' => '0000000000',
            'employee_signature' => 'System',
            'employee_signed_date' => now()->toDateString(),
            'year' => date('Y'),
        ]);

        return redirect()
            ->route('admin.attestations')
            ->with('success', 'Attestation created successfully! Awaiting HOD approval.');
    }

    public function edit(Attestation $attestation)
    {
        $departments = Department::orderBy('name')->get();

        return view('admin.attestations.edit', compact('attestation', 'departments'));
    }

    public function update(Attestation $attestation, Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'attestation_content' => 'nullable|string|min:10',
            'status' => 'required|in:pending,approved,rejected',
        ], [
            'department_id.required' => 'Please select a department.',
            'attestation_content.min' => 'Attestation content must be at least 10 characters.',
            'status.required' => 'Status is required.',
        ]);

        $attestation->update([
            'department_id' => $validated['department_id'],
            'attestation_content' => $validated['attestation_content'] ? trim($validated['attestation_content']) : $attestation->attestation_content,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.attestations')
            ->with('success', 'Attestation updated successfully!');
    }

    public function destroy(Attestation $attestation)
    {
        $attestation->delete();

        return redirect()
            ->route('admin.attestations')
            ->with('success', 'Attestation deleted successfully!');
    }
}
