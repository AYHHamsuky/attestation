<x-mail::message>
# Attestation Submitted Successfully

Dear {{ $employeeName }},

Thank you for submitting your occupational health and safety attestation form. We have successfully received your submission.

**Submission Details:**
- **Department:** {{ $department }}
- **Submission Date:** {{ $submittedDate }}

Your attestation is now awaiting review and approval from your Head of Department. You will receive an email notification once the review is complete.

If you have any questions regarding your submission, please don't hesitate to contact the QHSE Department.

<x-mail::button url="{{ config('app.url') }}/dashboard" color="green">
View Your Attestations
</x-mail::button>

Best regards,  
**Kaduna Electric Company**  
Occupational Health & Safety Department

---
*This is an automated email. Please do not reply directly to this message.*
</x-mail::message>
