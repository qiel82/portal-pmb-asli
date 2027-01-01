@php $item = $news ?? null; @endphp

<div class="flex flex-col gap-5">
    <x-input
        name="title"
        label="Judul Berita"
        :value="$item?->title"
        placeholder="Contoh: Pembukaan Beasiswa Nusantara 2026"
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
        label="Isi Berita"
        rows="7"
        :value="$item?->content"
        placeholder="Tuliskan isi berita secara lengkap..."
        :required="true"
    />
</div>
