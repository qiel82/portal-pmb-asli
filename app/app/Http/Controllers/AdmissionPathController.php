<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use Illuminate\View\View;

class AdmissionPathController extends Controller
{
    public function show(string $slug): View
    {
        $admissionPath = AdmissionPath::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.admission-paths.show', compact('admissionPath'));
    }
}
