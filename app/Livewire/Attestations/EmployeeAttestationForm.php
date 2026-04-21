<?php

namespace App\Livewire\Attestations;

use App\Mail\AttestationSubmittedConfirmation;
use App\Mail\AttestationSubmittedToHOD;
use App\Models\Attestation;
use App\Models\AttestationTemplate;
use App\Models\Department;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;

class EmployeeAttestationForm extends Component
{
    public $departments = [];

    public $selectedDepartmentId = '';

    public $template = null;

    public $hazards = [];

    // Form fields
    public $full_name = '';

    public $payroll_id = '';

    public $phone_no = '';

    public $accept_attestation = false;

    public $employee_signature = '';

    public $employee_signed_date = '';

    protected $rules = [
        'selectedDepartmentId' => 'required|exists:departments,id',
        'full_name' => 'required|string|max:255',
        'payroll_id' => 'required|string|max:50',
        'phone_no' => 'required|string|max:20',
        'accept_attestation' => 'required|accepted',
        'employee_signature' => 'required|string|max:255',
        'employee_signed_date' => 'required|date',
    ];

    protected $messages = [
        'selectedDepartmentId.required' => 'Please select a department.',
        'accept_attestation.accepted' => 'You must accept the attestation statement.',
    ];

    public function mount()
    {
        $this->departments = Department::orderBy('name')->get();
        $this->employee_signed_date = date('Y-m-d');
    }

    public function updatedSelectedDepartmentId($value)
    {
        if (empty($value)) {
            $this->template = null;
            $this->hazards = [];

            return;
        }

        $this->template = AttestationTemplate::where('department_id', $value)
            ->where('year', date('Y'))
            ->first();

        if ($this->template) {
            $this->hazards = is_array($this->template->hazards_risks)
                ? $this->template->hazards_risks
                : [];
        } else {
            $this->hazards = [];
        }
    }

    public function submit()
    {
        $this->validate();

        $department = Department::find($this->selectedDepartmentId);
        [$firstName, $lastName] = $this->splitName($this->full_name);

        $attestation = Attestation::create([
            'full_name' => $this->full_name,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'payroll_id' => $this->payroll_id,
            'email' => auth()->user()->email,
            'phone_no' => $this->phone_no,
            'employee_signature' => $this->employee_signature,
            'employee_signed_date' => $this->employee_signed_date,
            'department_id' => $this->selectedDepartmentId,
            'status' => 'pending',
            'submission_type' => 'employee',
            'year' => date('Y'),
        ]);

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

    public function render()
    {
        return view('livewire.attestations.employee-attestation-form');
    }

    /**
     * Split full name into first and last name for legacy compatibility.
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
