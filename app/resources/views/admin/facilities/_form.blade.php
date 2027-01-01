@php $item = $facility ?? null; @endphp

<div class="flex flex-col gap-5">
    <x-input
        name="name"
        label="Nama Fasilitas"
        :value="$item?->name"
        placeholder="Contoh: Perpustakaan Pusat"
        :required="true"
    />

    <x-textarea
        name="description"
        label="Deskripsi Fasilitas"
        rows="4"
        :value="$item?->description"
        placeholder="Jelaskan fasilitas dan manfaatnya bagi mahasiswa..."
        :required="true"
    />

    <x-input
        name="image_url"
        label="URL Gambar (Opsional)"
        :value="$item?->image_url"
        placeholder="/images/image_3.png atau https://..."
        hint="Bisa menggunakan gambar lokal (/images/image_3.png, /images/image_4.png) atau URL https://"
    />
</div>
