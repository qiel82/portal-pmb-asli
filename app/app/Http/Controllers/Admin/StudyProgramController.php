<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()
            ->withCount('inquiries')
            ->orderBy('name')
            ->get();

        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        StudyProgram::query()->create($validated);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        $studyProgram->update($validated);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        if ($studyProgram->inquiries()->exists()) {
            return redirect()
                ->route('admin.study-programs.index')
                ->with('error', 'Program studi tidak dapat dihapus karena sudah dipilih oleh data minat pendaftar.');
        }

        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string'],
        ], [
            'name.required' => 'Nama program studi wajib diisi.',
            'degree.required' => 'Jenjang wajib diisi (contoh: S1, D3, D4).',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ]);
    }
}
