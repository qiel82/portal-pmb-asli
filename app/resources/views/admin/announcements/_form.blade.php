@php $item = $announcement ?? null; @endphp

<div class="flex flex-col gap-5">
    <x-input
        name="title"
        label="Judul Pengumuman"
        :value="$item?->title"
        placeholder="Contoh: Jadwal Verifikasi Berkas Gelombang I"
        :required="true"
    />

    <x-input
        name="published_at"
        label="Tanggal Terbit (Opsional)"
        type="date"
        :value="$item?->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')"
        hint="Kosongkan jika ingin disimpan sebagai draf."
        class="tabular-nums max-w-xs"
    />

    <x-textarea
        name="content"
        label="Isi Pengumuman"
        rows="6"
        :value="$item?->content"
        placeholder="Tuliskan isi pengumuman resmi panitia..."
        :required="true"
    />
</div>
