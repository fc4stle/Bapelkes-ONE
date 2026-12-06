<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Kartu Peserta
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4 rounded-md tone-danger p-4 text-sm text-[var(--color-danger)]">
                    {{ session('error') }}
                </div>
            @endif

            @if ($pendaftaran->isPending())
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6 text-center">
                        <svg class="mx-auto h-16 w-16 text-[var(--color-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-[var(--color-text)]">Menunggu Verifikasi</h3>
                        <p class="mt-2 text-sm text-[var(--color-muted)]">
                            Pendaftaran Anda untuk pelatihan <strong>{{ $pendaftaran->pelatihan->nama }}</strong> sedang menunggu verifikasi dari panitia.
                            Kartu peserta akan tersedia setelah pendaftaran diverifikasi.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('pendaftarans.index') }}" class="inline-flex items-center px-4 py-2 border border-[var(--color-line)] shadow-sm text-sm font-medium rounded-md text-[var(--color-text)] bg-white hover:bg-[var(--color-bg)]">
                                Kembali ke Daftar Pendaftaran
                            </a>
                        </div>
                    </div>
                </div>
            @elseif ($pendaftaran->isDitolak())
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6 text-center">
                        <svg class="mx-auto h-16 w-16 text-[var(--color-danger)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-[var(--color-text)]">Pendaftaran Ditolak</h3>
                        <p class="mt-2 text-sm text-[var(--color-muted)]">
                            Pendaftaran Anda untuk pelatihan <strong>{{ $pendaftaran->pelatihan->nama }}</strong> telah ditolak.
                        </p>
                        @if ($pendaftaran->alasan_penolakan)
                            <div class="mt-4 rounded-md tone-danger p-4 text-sm text-[var(--color-danger)]">
                                <strong>Alasan:</strong> {{ $pendaftaran->alasan_penolakan }}
                            </div>
                        @endif
                        <div class="mt-6">
                            <a href="{{ route('pendaftarans.index') }}" class="inline-flex items-center px-4 py-2 border border-[var(--color-line)] shadow-sm text-sm font-medium rounded-md text-[var(--color-text)] bg-white hover:bg-[var(--color-bg)]">
                                Kembali ke Daftar Pendaftaran
                            </a>
                        </div>
                    </div>
                </div>
            @elseif ($pendaftaran->isDiverifikasi())
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="text-white px-6 py-4" style="background-color: var(--color-primary);">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-white">Kartu Peserta Digital</h3>
                                <p class="text-white text-sm">JOGJAKES Health Training Center</p>
                            </div>
                            <svg class="h-8 w-8 flex-shrink-0 opacity-80" style="color: white;" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm10.7 12.7L9 13l-2.7 2.7-1.4-1.4L9 10.2l6.1 6.1-1.4 1.4z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="px-6 py-6">
                        <div class="flex items-start space-x-4 sm:space-x-6">
                            <div class="flex-shrink-0">
                                <div class="h-20 w-20 rounded-full bg-[var(--color-bg)] flex items-center justify-center">
                                    <span class="text-2xl font-bold text-[var(--color-primary)]">
                                        {{ strtoupper(substr($pendaftaran->data_diri['nama'] ?? 'P', 0, 1)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-xl font-bold text-[var(--color-text)] break-words">{{ $pendaftaran->data_diri['nama'] ?? '-' }}</h4>
                                <p class="text-sm text-[var(--color-muted)]">NIK: {{ $pendaftaran->data_diri['nik'] ?? '-' }}</p>
                                <p class="text-sm text-[var(--color-muted)]">{{ $pendaftaran->data_diri['profesi'] ?? '-' }} &middot; {{ $pendaftaran->data_diri['instansi'] ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-[var(--color-line)] pt-6">
                            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <dt class="text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Pelatihan</dt>
                                    <dd class="mt-1 text-sm font-medium text-[var(--color-text)]">{{ $pendaftaran->pelatihan->nama }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Tanggal Pelatihan</dt>
                                    <dd class="mt-1 text-sm text-[var(--color-text)]">
                                        {{ $pendaftaran->pelatihan->tanggal_mulai->translatedFormat('d M Y') }} - {{ $pendaftaran->pelatihan->tanggal_selesai->translatedFormat('d M Y') }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Lokasi</dt>
                                    <dd class="mt-1 text-sm text-[var(--color-text)]">{{ $pendaftaran->pelatihan->lokasi }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Metode</dt>
                                    <dd class="mt-1 text-sm text-[var(--color-text)]">{{ $pendaftaran->pelatihan->metode->label() }}</dd>
                                </div>
                                @if ($pendaftaran->butuh_asrama && $pendaftaran->kamar)
                                    <div class="sm:col-span-2">
                                        <dt class="text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Asrama</dt>
                                        <dd class="mt-1 text-sm text-[var(--color-text)]">
                                            {{ $pendaftaran->kamar->asrama->nama }} - Kamar {{ $pendaftaran->kamar->nomor_kamar }}
                                            <br>
                                            <span class="text-[var(--color-muted)]">Check-in: {{ $pendaftaran->check_in->translatedFormat('d M Y') }} | Check-out: {{ $pendaftaran->check_out->translatedFormat('d M Y') }}</span>
                                        </dd>
                                    </div>
                                @elseif ($pendaftaran->butuh_asrama && !$pendaftaran->kamar)
                                    <div class="sm:col-span-2">
                                        <dt class="text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Asrama</dt>
                                        <dd class="mt-1 text-sm text-[var(--color-warning)]">Asrama penuh, tidak ada kamar tersedia</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        <div class="mt-6 border-t border-[var(--color-line)] pt-6">
                            <div class="flex flex-col items-center">
                                <p class="text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider mb-3">QR Code Presensi</p>
                                <div class="bg-white p-4 rounded-lg border-2 border-[var(--color-line)] inline-block max-w-full overflow-hidden [&>svg]:max-w-full [&>svg]:h-auto">
                                    {!! $qrCode !!}
                                </div>
                                <p class="mt-3 text-xs text-[var(--color-muted)] text-center">
                                    Kode: <span class="font-mono font-medium">{{ $pendaftaran->kode_presensi }}</span>
                                </p>
                                <p class="mt-1 text-xs text-[var(--color-muted)] text-center">
                                    Tunjukkan QR code ini saat presensi di lokasi pelatihan
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[var(--color-bg)] px-6 py-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex-1">
                                <p class="text-xs text-[var(--color-muted)] mb-2">
                                    Diverifikasi oleh: {{ $pendaftaran->verifier->name ?? 'Panitia' }} pada {{ $pendaftaran->verified_at->translatedFormat('d M Y H:i') }}
                                </p>
                                <p class="text-xs text-[var(--color-muted)]">
                                    Dokumen simulasi proyek akademik UNY, bukan dokumen resmi.
                                </p>
                            </div>
                            <button onclick="window.print()" class="print:hidden w-full sm:w-auto inline-flex items-center justify-center px-3 py-1.5 border border-[var(--color-line)] text-xs font-medium rounded-md text-[var(--color-text)] bg-white hover:bg-[var(--color-bg)]">
                                Cetak
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
