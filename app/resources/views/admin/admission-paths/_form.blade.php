@php
    $path = $admissionPath ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <x-input
            name="name"
            label="Nama Jalur Seleksi"
            :value="$path?->name"
            placeholder="Contoh: Jalur Prestasi Akademik (SNBP)"
            :required="true"
        />
    </div>

    <x-input
        name="quota"
        label="Kuota Daya Tampung"
        type="number"
        min="1"
        :value="$path?->quota"
        placeholder="1250"
        class="tabular-nums"
        :required="true"
    />

    <div class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Status Tampil di Publik</span>
        <label class="flex items-center gap-3 p-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-low cursor-pointer">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $path ? $path->is_active : true))
                class="rounded border-light-outline-variant text-biru-tua focus:ring-biru-tua"
            >
            <span class="font-body text-body-md text-light-on-surface">Aktifkan jalur ini (tampil di beranda &amp; form minat)</span>
        </label>
    </div>

    <x-input
        name="open_date"
        label="Tanggal Buka"
        type="date"
        :value="$path?->open_date?->format('Y-m-d')"
        class="tabular-nums"
        :required="true"
    />

    <x-input
        name="close_date"
        label="Tanggal Tutup"
        type="date"
        :value="$path?->close_date?->format('Y-m-d')"
        class="tabular-nums"
        :required="true"
    />

    <div class="md:col-span-2">
        <x-textarea
            name="description"
            label="Deskripsi Jalur Seleksi"
            rows="4"
            :value="$path?->description"
            placeholder="Jelaskan mekanisme seleksi, penilaian, dan sasaran peserta..."
            :required="true"
        />
    </div>

    <div class="md:col-span-2">
        <x-textarea
            name="requirements"
            label="Persyaratan Utama (satu poin per baris)"
            rows="5"
            :value="$path?->requirements"
            hint="Setiap baris baru akan ditampilkan sebagai satu poin persyaratan di halaman detail jalur."
            placeholder="Siswa SMA/SMK/MA kelas XII tahun berjalan.&#10;Memiliki NISN yang valid."
            :required="true"
        />
    </div>
</div>
