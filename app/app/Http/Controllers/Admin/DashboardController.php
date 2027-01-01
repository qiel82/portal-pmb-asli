<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $activePathsCount = AdmissionPath::query()->active()->count();
        $totalInquiriesCount = Inquiry::query()->count();
        $newInquiriesCount = Inquiry::query()->where('status', 'baru')->count();

        $activePathNames = AdmissionPath::query()
            ->active()
            ->orderBy('open_date')
            ->pluck('name')
            ->take(3)
            ->implode(', ');

        $latestInquiries = Inquiry::query()
            ->with(['studyProgram', 'admissionPath'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'activePathsCount',
            'totalInquiriesCount',
            'newInquiriesCount',
            'activePathNames',
            'latestInquiries',
        ));
    }
}
