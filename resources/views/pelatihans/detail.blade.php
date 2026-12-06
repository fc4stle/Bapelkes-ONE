<x-app-layout>
    <x-slot name="header">
        <x-page-header
            :title="$pelatihan->nama"
            :subtitle="$pelatihan->metode->label().' • '.$pelatihan->tanggal_mulai->translatedFormat('d M Y').' – '.$pelatihan->tanggal_selesai->translatedFormat('d M Y')"
        />
    </x-slot>

    @php
        $persen = (int) min(100, round($pelatihan->jumlahPendaftar() / max(1, $pelatihan->kuota) * 100));
        if ($pelatihan->sudahSelesai()) {
            [$labelStatus, $nadaStatus] = ['Pelatihan selesai', 'tone-neutral'];
        } elseif ($pelatihan->isFull()) {
            [$labelStatus, $nadaStatus] = ['Kuota penuh', 'tone-danger'];
        } elseif ($pelatihan->status === \App\Enums\StatusPelatihan::Dibuka) {
            [$labelStatus, $nadaStatus] = ['Pendaftaran dibuka', 'tone-success'];
        } elseif ($pelatihan->status === \App\Enums\StatusPelatihan::Ditutup) {
            [$labelStatus, $nadaStatus] = ['Pendaftaran ditutup', 'tone-warning'];
        } else {
            [$labelStatus, $nadaStatus] = [$pelatihan->status->label(), 'tone-neutral'];
        }
    @endphp

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-start">

                {{-- Kolom utama --}}
                <div class="lg:col-span-2 space-y-6">
                    <section data-reveal class="bg-[var(--color-surface)] border border-[var(--color-line)] rounded-[var(--radius-card)] p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-[var(--color-text)]">Tentang pelatihan</h2>
                        @if ($pelatihan->deskripsi)
                            <p class="mt-3 text-[var(--fs-body)] leading-relaxed text-[var(--color-muted)] whitespace-pre-line">{{ $pelatihan->deskripsi }}</p>
                        @else
                            <p class="mt-3 text-sm text-[var(--color-muted)]">Deskripsi belum ditambahkan oleh panitia.</p>
                        @endif

                        @if ($pelatihan->persyaratan)
                            <div class="mt-8 pt-6 border-t border-[var(--color-line)]">
                                <h3 class="text-base font-semibold text-[var(--color-text)]">Persyaratan</h3>
                                <p class="mt-2 text-[var(--fs-body)] leading-relaxed text-[var(--color-muted)] whitespace-pre-line">{{ $pelatihan->persyaratan }}</p>
                            </div>
                        @endif
                    </section>

                    <section data-reveal data-reveal-delay="1" class="bg-[var(--color-surface)] border border-[var(--color-line)] rounded-[var(--radius-card)] p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-[var(--color-text)]">Alur setelah mendaftar</h2>
                        <ol class="mt-5 space-y-5">
                            @foreach ([
                                ['Ajukan pendaftaran', 'Isi data diri dari akun pesertamu.'],
                                ['Menunggu verifikasi panitia', 'Statusnya bisa kamu pantau di halaman pendaftaran.'],
                                ['Kartu peserta dan presensi', 'Setelah terverifikasi, cetak kartu lalu tunjukkan QR saat hari pelatihan.'],
                                ['Sertifikat', 'Tersedia setelah pelatihan selesai dan kehadiranmu tercatat.'],
                            ] as $i => [$judul, $isi])
                                <li class="flex gap-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white" style="background-color: var(--color-primary);">{{ $i + 1 }}</span>
                                    <div>
                                        <p class="font-semibold text-[var(--color-text)]">{{ $judul }}</p>
                                        <p class="text-sm text-[var(--color-muted)]">{{ $isi }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                </div>

                {{-- Panel samping --}}
                <aside data-reveal data-reveal-delay="2" class="lg:sticky lg:top-24 bg-[var(--color-surface)] border border-[var(--color-line)] rounded-[var(--radius-card)] p-6 shadow-sm">
                    <span class="{{ $nadaStatus }} inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold">{{ $labelStatus }}</span>

                    <dl class="mt-5 space-y-4 text-sm">
                        <div>
                            <dt class="text-[var(--fs-caption)] text-[var(--color-muted)]">Tanggal</dt>
                            <dd class="font-medium text-[var(--color-text)]">{{ $pelatihan->tanggal_mulai->translatedFormat('d M Y') }} &ndash; {{ $pelatihan->tanggal_selesai->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[var(--fs-caption)] text-[var(--color-muted)]">Lokasi</dt>
                            <dd class="font-medium text-[var(--color-text)]">{{ $pelatihan->lokasi }}</dd>
                        </div>
                        <div>
                            <dt class="text-[var(--fs-caption)] text-[var(--color-muted)]">Metode</dt>
                            <dd class="font-medium text-[var(--color-text)]">{{ $pelatihan->metode->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-[var(--fs-caption)] text-[var(--color-muted)]">Kuota</dt>
                            <dd class="font-medium text-[var(--color-text)]">{{ $pelatihan->jumlahPendaftar() }} / {{ $pelatihan->kuota }}</dd>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full" style="background-color: var(--color-primary-soft);" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persen }}" aria-label="Kuota terisi">
                                <div class="h-full rounded-full" style="width: {{ $persen }}%; background-color: var(--color-primary);"></div>
                            </div>
                            <p class="mt-1 text-xs text-[var(--color-muted)]">
                                @if ($pelatihan->isFull())
                                    Semua kursi sudah terisi.
                                @else
                                    Sisa {{ $pelatihan->sisaKuota() }} kursi.
                                @endif
                            </p>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-col gap-3">
                        @auth
                            @if ($sudahDaftar)
                                <p class="text-sm text-[var(--color-muted)]">Anda sudah terdaftar pada pelatihan ini.</p>
                            @elseif ($pelatihan->isFull())
                                <x-primary-button type="button" disabled class="w-full justify-center">Kuota Penuh</x-primary-button>
                            @else
                                <a href="{{ route('pelatihan.daftar', $pelatihan) }}" class="block">
                                    <x-primary-button type="button" class="w-full justify-center">Ajukan Pendaftaran</x-primary-button>
                                </a>
                            @endif
                        @else
                            @if ($pelatihan->isFull())
                                <x-primary-button type="button" disabled class="w-full justify-center">Kuota Penuh</x-primary-button>
                            @else
                                <a href="{{ route('register') }}" class="block">
                                    <x-primary-button type="button" class="w-full justify-center">Daftar Akun</x-primary-button>
                                </a>
                                <a href="{{ route('login') }}" class="text-center text-sm font-medium" style="color: var(--color-primary);">
                                    Sudah punya akun? Masuk
                                </a>
                            @endif
                        @endauth

                        <a href="{{ route('pelatihan.katalog') }}" class="text-center text-sm font-medium text-[var(--color-muted)] hover:text-[var(--color-text)]">
                            &larr; Kembali ke katalog
                        </a>
                    </div>
                </aside>
            </div>

            @if ($lainnya->isNotEmpty())
                <section data-reveal class="mt-12" aria-labelledby="judul-lainnya">
                    <h2 id="judul-lainnya" class="text-xl font-bold text-[var(--color-text)]">Pelatihan terbuka lainnya</h2>
                    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach ($lainnya as $item)
                            <a href="{{ route('pelatihan.detail', $item) }}" data-lainnya-card class="block rounded-[var(--radius-card)] border border-[var(--color-line)] bg-[var(--color-surface)] p-5 transition hover:shadow-md hover:-translate-y-0.5">
                                <h3 class="font-bold text-[var(--color-text)]">{{ $item->nama }}</h3>
                                <p class="mt-2 text-sm text-[var(--color-muted)]">{{ $item->tanggal_mulai->translatedFormat('d M Y') }} &ndash; {{ $item->tanggal_selesai->translatedFormat('d M Y') }}</p>
                                <p class="mt-1 text-sm text-[var(--color-muted)]">{{ $item->lokasi }}</p>
                                <span class="mt-4 inline-block text-sm font-semibold" style="color: var(--color-primary);">Lihat detail &rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
