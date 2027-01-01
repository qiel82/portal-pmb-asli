<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'semua');

        $query = Inquiry::query()
            ->with(['studyProgram', 'admissionPath'])
            ->latest();

        if (in_array($statusFilter, Inquiry::STATUSES, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'semua';
        }

        $inquiries = $query->paginate(15)->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'statusFilter'));
    }

    public function show(Inquiry $inquiry): View
    {
        $inquiry->load(['studyProgram', 'admissionPath']);

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Inquiry::STATUSES)],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return back()->with('success', 'Status data minat ' . $inquiry->name . ' berhasil diperbarui.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $name = $inquiry->name;
        $inquiry->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('success', "Data minat {$name} berhasil dihapus.");
    }
}
