<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function create(Request $request): View
    {
        $admissionPaths = AdmissionPath::query()
            ->active()
            ->orderBy('name')
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->get();

        $selectedPathSlug = $request->query('jalur');
        $selectedPathId = $admissionPaths->firstWhere('slug', $selectedPathSlug)?->id;

        return view('public.inquiries.create', compact(
            'admissionPaths',
            'studyPrograms',
            'selectedPathId',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        // Bersihkan pemisah seperti spasi atau tanda hubung pada nomor HP sebelum validasi digit
        $normalizedPhone = preg_replace('/[^0-9]/', '', (string) $request->input('phone'));
        $request->merge(['phone' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'regex:/^[0-9]{9,15}$/'],
            'school_origin' => ['required', 'string', 'max:255'],
            'study_program_id' => ['required', Rule::exists('study_programs', 'id')],
            'admission_path_id' => [
                'required',
                Rule::exists('admission_paths', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid, contoh: nama@email.com.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor HP harus berisi 9 sampai 15 digit angka.',
            'school_origin.required' => 'Asal sekolah wajib diisi.',
            'study_program_id.required' => 'Pilih salah satu program studi yang diminati.',
            'study_program_id.exists' => 'Program studi yang dipilih tidak valid.',
            'admission_path_id.required' => 'Pilih jalur seleksi yang ingin diikuti.',
            'admission_path_id.exists' => 'Jalur seleksi tidak tersedia atau sedang tidak aktif.',
            'message.max' => 'Pesan maksimal 1000 karakter.',
        ]);

        $validated['status'] = 'baru';

        Inquiry::query()->create($validated);

        return redirect()
            ->route('inquiries.create')
            ->with('success', 'Formulir minat daftar Anda berhasil dikirim. Panitia PMB akan segera menghubungi Anda melalui email atau nomor HP yang terdaftar.');
    }
}
