<?php

namespace App\Http\Controllers;

use App\Mail\AttestationSubmittedConfirmation;
use App\Mail\AttestationSubmittedToHOD;
use App\Models\Attestation;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AttestationController extends Controller
{
    public function store(Request $request, Department $department)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'payroll_id' => ['required', 'string', 'max:50'],
            'phone_no' => ['required', 'string', 'max:20'],
            'accept_attestation' => ['required', 'accepted'],
            'employee_signature' => ['required', 'string', 'max:255'],
            'employee_signed_date' => ['required', 'date'],
        ]);

        [$firstName, $lastName] = $this->splitName($validated['full_name']);

        $attestation = Attestation::create([
            'full_name' => $validated['full_name'],
            'first_name' => $firstName,
            'last_name' => $lastName,
            'payroll_id' => $validated['payroll_id'],
            'email' => auth()->user()->email,
            'phone_no' => $validated['phone_no'],
            'employee_signature' => $validated['employee_signature'],
            'employee_signed_date' => $validated['employee_signed_date'],
            'department_id' => $department->id,
            'status' => 'pending',
            'submission_type' => 'employee',
            'year' => date('Y'),
        ]);

        // Queue confirmation email to employee
        if (! empty($attestation->email)) {
            Mail::queue(new AttestationSubmittedConfirmation($attestation));
        }

        // Queue notification email to HOD
        $hod = $department->users()
            ->where('role', 'hod')
            ->first();

        if ($hod) {
            Mail::queue(new AttestationSubmittedToHOD($attestation, $hod->email));
        }

        return redirect()
            ->route('attestations.success')
            ->with('success', 'Your attestation has been submitted successfully!');
    }

    /**
     * Split a full name into first and last name for backward compatibility.
     *
     * @return array{0: string, 1: string}
     */
    private function splitName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $firstName = $parts[0] ?? '';
        $lastName = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : $firstName;

        return [Str::limit($firstName, 255, ''), Str::limit($lastName, 255, '')];
    }
}
