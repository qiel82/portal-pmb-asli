@php $program = $studyProgram ?? null; @endphp

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <div class="md:col-span-2">
        <x-input
            name="name"
            label="Nama Program Studi"
            :value="$program?->name"
            placeholder="Contoh: Teknik Informatika"
            :required="true"
        />
    </div>

    <x-input
        name="degree"
        label="Jenjang"
        :value="$program?->degree"
        placeholder="Contoh: S1, D3, D4"
        :required="true"
    />

    <div class="md:col-span-3">
        <x-textarea
            name="description"
            label="Deskripsi Program Studi"
            rows="4"
            :value="$program?->description"
            placeholder="Jelaskan fakultas, fokus keilmuan, dan keunggulan program studi..."
            :required="true"
        />
    </div>
</div>
