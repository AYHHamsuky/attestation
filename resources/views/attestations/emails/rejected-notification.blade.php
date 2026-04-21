<x-mail::message>
# Attestation Requires Revision

Dear {{ $employeeName }},

Your occupational health and safety attestation has been reviewed and requires revision before it can be approved.

**Details:**
- **Department:** {{ $department }}
- **Reviewed Date & Time:** {{ $rejectedDate }}
- **Status:** Requires Revision

**Reason for Revision:**
{{ $rejectionReason }}

Please review the feedback provided above and resubmit your attestation with the necessary corrections. Your Head of Department is ready to assist you with any clarifications.

<x-mail::button url="{{ config('app.url') }}/attestations" color="warning">
Resubmit Attestation
</x-mail::button>

If you have any questions or need further assistance, please contact your Head of Department or the QHSE Department.

Best regards,  
**Kaduna Electric Company**  
Occupational Health & Safety Department

---
*This is an automated email. Please do not reply directly to this message.*
</x-mail::message>
