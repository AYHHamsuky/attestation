<x-mail::message>
# New Attestation Awaiting Review

Dear Head of Department,

A new occupational health and safety attestation has been submitted and requires your review and approval.

**Employee Details:**
- **Name:** {{ $employeeName }}
- **Department:** {{ $department }}
- **Designation:** {{ $designation }}
- **Submission Date & Time:** {{ $submittedDate }}

Please log in to the Attestation Management System to review and process this submission. You can approve or request revisions as needed.

<x-mail::button url="{{ config('app.url') }}/hod/approvals" color="blue">
Review Attestation
</x-mail::button>

**Note:** This attestation (ID: #{{ $attestationId }}) is now pending your action. Please review it at your earliest convenience.

Best regards,  
**Kaduna Electric Company**  
Attestation Management System

---
*This is an automated email. Please do not reply directly to this message.*
</x-mail::message>
