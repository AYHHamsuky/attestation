<x-mail::message>
# Attestation Approved Successfully ✓

Dear {{ $employeeName }},

Great news! Your occupational health and safety attestation has been **approved** by your Head of Department.

**Approval Details:**
- **Department:** {{ $department }}
- **Approval Date & Time:** {{ $approvedDate }}
- **Status:** Approved

Your attestation is now complete and has been archived in the system. Thank you for ensuring compliance with our occupational health and safety requirements.

<x-mail::button url="{{ config('app.url') }}/dashboard" color="green">
View Archived Attestations
</x-mail::button>

If you have any questions or need further assistance, please contact the QHSE Department.

Best regards,  
**Kaduna Electric Company**  
Occupational Health & Safety Department

---
*This is an automated email. Please do not reply directly to this message.*
</x-mail::message>
