<?php

namespace App\Http\Controllers;

use App\Models\Attestation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): RedirectResponse|View
    {
        $user = auth()->user();

        // Admin, Super Admin, and QHSE see the dashboard with stats
        if ($user->hasAdminAccess()) {
            $stats = Attestation::query()
                ->selectRaw("COUNT(*) as total")
                ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
                ->selectRaw("SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved")
                ->first();

            $totalSubmissions = (int) $stats->total;
            $pendingReview = (int) $stats->pending;
            $approved = (int) $stats->approved;
            $recentSubmissions = Attestation::with('department')->latest()->limit(5)->get();

            return view('dashboard', compact(
                'totalSubmissions',
                'pendingReview',
                'approved',
                'recentSubmissions'
            ));
        }

        // Other roles get redirected to their respective areas
        return match ($user->role) {
            'hod' => redirect()->route('hod.approvals.index'),
            'employee' => redirect()->route('attestations.index'),
            default => redirect()->route('home'),
        };
    }
}
