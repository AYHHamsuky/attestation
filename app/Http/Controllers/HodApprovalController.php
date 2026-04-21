<?php

namespace App\Http\Controllers;

use App\Mail\AttestationApprovedNotification;
use App\Mail\AttestationRejectedNotification;
use App\Models\Attestation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HodApprovalController extends Controller
{
    public function index(Request $request)
    {
        $hodDepartmentId = auth()->user()->department_id;
        $status = $request->query('status');
        $allowedStatuses = ['pending', 'approved', 'rejected'];

        $query = Attestation::where('department_id', $hodDepartmentId)
            ->where('submission_type', 'employee')
            ->with('department')
            ->orderBy('created_at', 'desc');

        if (in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $attestations = $query->paginate(15)->withQueryString();

        return view('hod.approvals.index', ['attestations' => $attestations]);
    }

    public function show(Attestation $attestation)
    {
        // Verify HOD is from the same department
        if (auth()->user()->department_id !== $attestation->department_id) {
            abort(403, 'Unauthorized access.');
        }

        $attestation->load('department');

        return view('hod.approvals.show', ['attestation' => $attestation]);
    }

    public function edit(Attestation $attestation)
    {
        // Verify HOD is from the same department
        if (auth()->user()->department_id !== $attestation->department_id) {
            abort(403, 'Unauthorized access.');
        }

        return redirect()->route('hod.approvals.show', $attestation);
    }

    public function update(Attestation $attestation, Request $request)
    {
        // Verify HOD is from the same department
        if (auth()->user()->department_id !== $attestation->department_id) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string|max:500|required_if:status,rejected',
        ], [
            'status.required' => 'Status is required.',
            'rejection_reason.required_if' => 'Rejection reason is required when rejecting.',
        ]);

        $updateData = ['status' => $validated['status']];

        if ($validated['status'] === 'rejected') {
            $updateData['rejection_reason'] = $validated['rejection_reason'];
        }

        $attestation->update($updateData);

        return redirect()
            ->route('hod.approvals.index')
            ->with('success', 'Attestation status updated successfully!');
    }

    public function approve(Attestation $attestation)
    {
        // Verify HOD is from the same department
        if (auth()->user()->department_id !== $attestation->department_id) {
            abort(403, 'Unauthorized access.');
        }

        $attestation->update([
            'status' => 'approved',
        ]);

        // Queue approval email to employee
        if (! empty($attestation->email)) {
            Mail::queue(new AttestationApprovedNotification($attestation));
        }

        return redirect()
            ->route('hod.approvals.index')
            ->with('success', 'Attestation approved successfully!');
    }

    public function reject(Attestation $attestation, Request $request)
    {
        // Verify HOD is from the same department
        if (auth()->user()->department_id !== $attestation->department_id) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $attestation->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        // Queue rejection email to employee
        if (! empty($attestation->email)) {
            Mail::queue(new AttestationRejectedNotification($attestation, $validated['rejection_reason']));
        }

        return redirect()
            ->route('hod.approvals.index')
            ->with('success', 'Attestation rejected.');
    }
}
