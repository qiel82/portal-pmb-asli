@props([
    'action',
    'title' => 'Konfirmasi Hapus',
    'message' => 'Data yang dihapus tidak dapat dikembalikan. Lanjutkan?',
    'label' => 'Hapus',
    'fullWidth' => false,
])

<div x-data="{ open: false }" class="{{ $fullWidth ? 'w-full' : 'inline-flex' }}">
    <button
        type="button"
        @click="open = true"
        class="{{ $fullWidth ? 'w-full' : '' }} inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-error font-label text-label-md hover:bg-light-error-container transition-colors whitespace-nowrap"
    >
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
        <span>{{ $label }}</span>
    </button>

    <div
        x-cloak
        x-show="open"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-light-on-surface/60 text-left"
    >
        <div
            @click.outside="open = false"
            role="dialog"
            aria-modal="true"
            class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-xl p-6 flex flex-col gap-5"
        >
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">warning</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 class="font-headline text-title-lg text-light-on-surface">{{ $title }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $message }}</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-light-outline-variant">
                <button
                    type="button"
                    @click="open = false"
                    class="px-4 py-2 rounded-md border border-light-outline-variant text-light-on-surface font-label text-label-md hover:bg-light-surface-container-low transition-colors"
                >
                    Batal
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-md bg-light-error text-light-on-error font-label text-label-md hover:opacity-90 transition-opacity"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
