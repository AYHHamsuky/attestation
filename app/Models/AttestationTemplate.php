<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttestationTemplate extends Model
{
    protected $fillable = [
        'department_id',
        'year',
        'hazards_risks',
        'attestation_statement',
        'mandatory_note',
        'hazards_file_path',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'hazards_risks' => 'json',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
