<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attestation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'full_name',
        'first_name',
        'last_name',
        'middle_name',
        'payroll_id',
        'designation',
        'work_location',
        'email',
        'phone_no',
        'address',
        'employee_signature',
        'employee_signed_date',
        'department_id',
        'attestation_file',
        'attestation_content',
        'status',
        'rejection_reason',
        'year',
        'submission_type',
    ];

    protected $casts = [
        'employee_signed_date' => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get a normalized employee name across legacy and simplified schemas.
     */
    public function getEmployeeNameAttribute(): string
    {
        $fullName = trim((string) $this->full_name);
        if ($fullName !== '') {
            return $fullName;
        }

        $legacyName = trim(implode(' ', array_filter([
            $this->first_name,
            $this->last_name,
        ])));

        return $legacyName !== '' ? $legacyName : 'Unknown Employee';
    }
}
