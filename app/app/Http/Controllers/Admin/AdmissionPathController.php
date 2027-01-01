<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionPath;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdmissionPathController extends Controller
{
    public function index(): View
    {
        $admissionPaths = AdmissionPath::query()
            ->withCount('inquiries')
            ->orderBy('open_date')
            ->get();

        return view('admin.admission-paths.index', compact('admissionPaths'));
    }

    public function create(): View
    {
        return view('admin.admission-paths.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePath($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        AdmissionPath::query()->create($validated);

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Jalur seleksi berhasil ditambahkan.');
    }

    public function edit(AdmissionPath $admissionPath): View
    {
        return view('admin.admission-paths.edit', compact('admissionPath'));
    }

    public function update(Request $request, AdmissionPath $admissionPath): RedirectResponse
    {
        $validated = $this->validatePath($request);
        if ($validated['name'] !== $admissionPath->name) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name'], $admissionPath->id);
        }
        $validated['is_active'] = $request->boolean('is_active');

        $admissionPath->update($validated);

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Perubahan jalur seleksi berhasil disimpan.');
    }

    public function destroy(AdmissionPath $admissionPath): RedirectResponse
    {
        if ($admissionPath->inquiries()->exists()) {
            return redirect()
                ->route('admin.admission-paths.index')
                ->with('error', 'Jalur seleksi tidak dapat dihapus karena sudah memiliki data minat pendaftar. Nonaktifkan jalur ini jika tidak ingin ditampilkan.');
        }

        $admissionPath->delete();

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Jalur seleksi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePath(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'quota' => ['required', 'integer', 'min:1'],
            'open_date' => ['required', 'date'],
            'close_date' => ['required', 'date', 'after_or_equal:open_date'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama jalur seleksi wajib diisi.',
            'description.required' => 'Deskripsi jalur seleksi wajib diisi.',
            'requirements.required' => 'Persyaratan pendaftaran wajib diisi.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka bulat.',
            'quota.min' => 'Kuota minimal 1 kursi.',
            'open_date.required' => 'Tanggal buka wajib ditentukan.',
            'close_date.required' => 'Tanggal tutup wajib ditentukan.',
            'close_date.after_or_equal' => 'Tanggal tutup tidak boleh sebelum tanggal buka.',
        ]);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'jalur-seleksi';
        $counter = 2;

        while (
            AdmissionPath::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
