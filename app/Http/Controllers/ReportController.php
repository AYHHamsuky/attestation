<?php

namespace App\Http\Controllers;

use App\Models\Attestation;
use App\Models\Department;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);

        $stats = $this->applyFilters(Attestation::query(), $request)
            ->selectRaw("COUNT(*) as total")
            ->selectRaw("SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved")
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected")
            ->first();

        $totalSubmissions = (int) $stats->total;
        $approvedSubmissions = (int) $stats->approved;
        $pendingSubmissions = (int) $stats->pending;
        $rejectedSubmissions = (int) $stats->rejected;

        $departmentSummary = $this->applyFilters(Attestation::query(), $request)
            ->selectRaw('department_id, COUNT(*) as total')
            ->with('department:id,name')
            ->groupBy('department_id')
            ->orderByDesc('total')
            ->get();

        $employeeExpression = "COALESCE(NULLIF(full_name, ''), TRIM(CONCAT(first_name, ' ', last_name)))";

        $userSummary = $this->applyFilters(Attestation::query(), $request)
            ->selectRaw("{$employeeExpression} as employee_name, email, COUNT(*) as submissions, MAX(created_at) as last_submission")
            ->groupByRaw("{$employeeExpression}, email")
            ->orderByDesc('submissions')
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', [
            'departments' => $departments,
            'totalSubmissions' => $totalSubmissions,
            'approvedSubmissions' => $approvedSubmissions,
            'pendingSubmissions' => $pendingSubmissions,
            'rejectedSubmissions' => $rejectedSubmissions,
            'departmentSummary' => $departmentSummary,
            'userSummary' => $userSummary,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = $this->applyFilters(
            Attestation::query()->with('department:id,name'),
            $request
        )->orderByDesc('created_at');

        $filename = 'attestation-report-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');

            // UTF-8 BOM for Excel compatibility on Windows.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Submission Date',
                'Employee Name',
                'Email',
                'Payroll ID',
                'Department',
                'Status',
                'Submission Type',
                'Year',
            ]);

            $query->chunk(500, function ($rows) use ($output) {
                foreach ($rows as $row) {
                    fputcsv($output, [
                        optional($row->created_at)->format('Y-m-d H:i:s'),
                        $row->employee_name,
                        $row->email,
                        $row->payroll_id,
                        $row->department?->name,
                        $row->status,
                        $row->submission_type,
                        $row->year,
                    ]);
                }
            });

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->integer('department_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('submission_type')) {
            $query->where('submission_type', $request->string('submission_type'));
        }

        if ($request->filled('year')) {
            $query->where('year', $request->integer('year'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from')->format('Y-m-d'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to')->format('Y-m-d'));
        }

        return $query;
    }
}
