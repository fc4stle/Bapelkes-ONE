<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Dasbor Admin" subtitle="Kelola akun dan pantau aktivitas sistem." />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Ringkasan akun --}}
            <section data-reveal data-admin-ringkasan class="rounded-xl border bg-white overflow-hidden" style="border-color: var(--color-line); border-top: 4px solid var(--color-accent);">
                <div class="grid grid-cols-2 xl:grid-cols-5 gap-px bg-[var(--color-line)]">
                    @foreach ([
                        ['Total akun', $totalAkun],
                        ['Peserta', $totalPeserta],
                        ['Panitia', $totalPanitia],
                        ['Admin', $totalAdmin],
                        ['Akun nonaktif', $totalNonaktif],
                    ] as [$label, $nilai])
                        <div class="p-5 bg-white">
                            <p class="text-xs font-medium text-[var(--color-muted)]">{{ $label }}</p>
                            <p class="text-3xl font-semibold text-[var(--color-text)] mt-2" data-count-to="{{ $nilai }}">{{ $nilai }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                {{-- Aktivitas terbaru --}}
                <section data-reveal data-reveal-delay="1" class="lg:col-span-2 rounded-xl border bg-white p-6" style="border-color: var(--color-line);">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-lg font-bold text-[var(--color-text)]">Aktivitas terbaru</h2>
                        <a href="{{ route('admin.aktivitas.index') }}" class="text-sm font-medium text-[var(--color-primary)] hover:underline">Lihat semua &rarr;</a>
                    </div>

                    @if ($aktivitasTerbaru->isEmpty())
                        <p class="mt-4 text-sm text-[var(--color-muted)]">Belum ada aktivitas tercatat.</p>
                    @else
                        <ul class="mt-4 divide-y divide-[var(--color-line)]">
                            @foreach ($aktivitasTerbaru as $log)
                                <li class="py-3" data-aktivitas-item>
                                    <p class="text-sm text-[var(--color-text)]">{{ $log->deskripsi }}</p>
                                    <p class="mt-1 text-xs text-[var(--color-muted)]">
                                        {{ $log->pelaku?->name ?? 'Sistem' }}
                                        &middot; {{ ucfirst(str_replace('_', ' ', $log->aksi)) }}
                                        &middot; {{ $log->created_at?->diffForHumans() }}
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Pintasan --}}
                <section data-reveal data-reveal-delay="2" class="rounded-xl border bg-white p-6" style="border-color: var(--color-line);">
                    <h2 class="text-lg font-bold text-[var(--color-text)]">Pintasan</h2>
                    <div class="mt-4 flex flex-col gap-3">
                        <a href="{{ route('admin.users.index') }}" class="rounded-lg border px-4 py-3 text-sm font-semibold text-[var(--color-text)] hover:bg-[var(--color-primary-soft)]" style="border-color: var(--color-line);">Kelola pengguna</a>
                        <a href="{{ route('admin.users.create') }}" class="rounded-lg border px-4 py-3 text-sm font-semibold text-[var(--color-text)] hover:bg-[var(--color-primary-soft)]" style="border-color: var(--color-line);">Tambah pengguna</a>
                        <a href="{{ route('admin.aktivitas.index') }}" class="rounded-lg border px-4 py-3 text-sm font-semibold text-[var(--color-text)] hover:bg-[var(--color-primary-soft)]" style="border-color: var(--color-line);">Log aktivitas</a>
                        <a href="{{ route('panitia.dashboard') }}" class="rounded-lg border px-4 py-3 text-sm font-semibold text-[var(--color-text)] hover:bg-[var(--color-primary-soft)]" style="border-color: var(--color-line);">Rekap panitia</a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
