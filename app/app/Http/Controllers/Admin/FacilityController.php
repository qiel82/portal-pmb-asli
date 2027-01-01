<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()->orderBy('id')->get();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFacility($request);

        Facility::query()->create($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $this->validateFacility($request);

        $facility->update($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFacility(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
        ]);

        // Izinkan hanya path lokal (/images/...) atau URL http/https agar aman dari skema javascript:
        if (! empty($validated['image_url'])) {
            $url = trim($validated['image_url']);
            $isLocalPath = str_starts_with($url, '/');
            $isHttpUrl = filter_var($url, FILTER_VALIDATE_URL) !== false
                && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true);

            if (! $isLocalPath && ! $isHttpUrl) {
                $request->validate([
                    'image_url' => ['url:http,https'],
                ], [
                    'image_url.url' => 'URL gambar harus berupa alamat http/https atau path lokal diawali /.',
                ]);
            }

            $validated['image_url'] = $url;
        } else {
            $validated['image_url'] = null;
        }

        return $validated;
    }
}
