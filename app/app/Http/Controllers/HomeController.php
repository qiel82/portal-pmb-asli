<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $admissionPaths = AdmissionPath::query()
            ->active()
            ->orderBy('open_date')
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->get();

        $facilities = Facility::query()
            ->orderByRaw('CASE WHEN image_url IS NULL THEN 1 ELSE 0 END')
            ->orderBy('id')
            ->get();

        $newsItems = News::query()
            ->published()
            ->take(3)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->take(6)
            ->get();

        $totalQuota = (int) $admissionPaths->sum('quota');

        return view('public.home', compact(
            'admissionPaths',
            'studyPrograms',
            'facilities',
            'newsItems',
            'announcements',
            'totalQuota',
        ));
    }
}
