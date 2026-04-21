# Test User Credentials

All test users have the password: **`password`**

## Admin User
- **Email:** admin@kadunaelectric.com
- **Name:** Admin User
- **Role:** Admin
- **Department:** None (Global Access)
- **Access:** `/admin/attestations`, `/admin/attestation-templates`

## Head of Department (HOD) Users

### Engineering HOD
- **Email:** john.obi@kadunaelectric.com
- **Name:** Engr. John Obi
- **Role:** HOD
- **Department:** Engineering
- **Access:** `/hod/approvals` (reviews Engineering dept attestations)

### RPU HOD
- **Email:** ibrahim.hassan@kadunaelectric.com
- **Name:** Mallam Ibrahim Hassan
- **Role:** HOD
- **Department:** RPU (Resources Planning Unit)
- **Access:** `/hod/approvals` (reviews RPU dept attestations)

### Admin Department HOD
- **Email:** kunle.adebayo@kadunaelectric.com
- **Name:** Kunle Adebayo
- **Role:** HOD
- **Department:** Admin
- **Access:** `/hod/approvals` (reviews Admin dept attestations)

### Commercial Department HOD
- **Email:** musa.aliyu@kadunaelectric.com
- **Name:** Musa Aliyu
- **Role:** HOD
- **Department:** Commercial
- **Access:** `/hod/approvals` (reviews Commercial dept attestations)

## QHSE Officer
- **Email:** fatima.yusufu@kadunaelectric.com
- **Name:** Dr. Fatima Yusufu
- **Role:** QHSE
- **Department:** None (Global Compliance Officer)
- **Access:** Dashboard for compliance reporting (coming soon)

## Employee Users

### Engineering Department Employees
1. **Ade Olawale** (ade.olawale@kadunaelectric.com)
2. **Chioma Ejiofor** (chioma.ejiofor@kadunaelectric.com)

### RPU Department Employees
1. **Akeeb Mohammed** (akeeb.mohammed@kadunaelectric.com)
2. **Zainab Ahmed** (zainab.ahmed@kadunaelectric.com)

### Admin Department Employees
1. **Tunde Okafor** (tunde.okafor@kadunaelectric.com)
2. **Ngozi Ibe** (ngozi.ibe@kadunaelectric.com)

### Commercial Department Employees
1. **Blessing Obi** (blessing.obi@kadunaelectric.com)
2. **Amara Nwosu** (amara.nwosu@kadunaelectric.com)

**Access:** `/attestations` (submit attestations for their department)

## Testing Workflow

1. **Employee Path:**
   - Login as employee (e.g., ade.olawale@kadunaelectric.com : password)
   - Redirected to `/attestations`
   - Select department and fill attestation form
   - Submit

2. **HOD Review Path:**
   - Login as HOD (e.g., john.obi@kadunaelectric.com : password)
   - Redirected to `/hod/approvals`
   - Review pending attestations
   - Approve or reject with reasons

3. **Admin Management Path:**
   - Login as admin (admin@kadunaelectric.com : password)
   - Redirected to `/admin/attestations`
   - Create/manage templates and attestations
   - View all submissions

## Login URL
`http://attestationapp.test/login`
