<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Pendaftaran Saya
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-[var(--sp-6)]">
            <h1 class="text-[var(--fs-h1)] font-bold text-[var(--color-text)]">Pendaftaran Saya</h1>
            <a href="{{ route('pelatihan.katalog') }}">
                <x-primary-button type="button">Daftar Pelatihan</x-primary-button>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-[var(--sp-4)] rounded-[var(--radius-btn)] tone-success p-[var(--sp-4)] text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-[var(--sp-4)] rounded-[var(--radius-btn)] tone-danger p-[var(--sp-4)] text-sm text-[var(--color-danger)]">
                {{ session('error') }}
            </div>
        @endif

        @if ($pendaftarans->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-[var(--color-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-[var(--color-text)]">Belum ada pendaftaran</h3>
                <p class="mt-1 text-sm text-[var(--color-muted)]">Anda belum mendaftar pada pelatihan manapun.</p>
                <div class="mt-[var(--sp-6)]">
                    <a href="{{ route('pelatihan.katalog') }}">
                        <x-primary-button type="button">Daftar Pelatihan</x-primary-button>
                    </a>
                </div>
            </div>
        @else
            {{-- Tampilan kartu untuk mobile: tabel lebar meluber di layar sempit, jadi di bawah sm: breakpoint diganti kartu bertumpuk --}}
            <div class="space-y-[var(--sp-3)] sm:hidden">
                @foreach ($pendaftarans as $pendaftaran)
                    @php
                        $statusMap = [
                            'pending' => 'pending',
                            'diverifikasi' => 'approved',
                            'ditolak' => 'rejected',
                        ];
                        $badgeStatus = $statusMap[$pendaftaran->status_verifikasi] ?? 'pending';
                    @endphp
                    <div class="bg-white border border-[var(--color-line)] rounded-[var(--radius-card)] p-[var(--sp-4)]">
                        <div class="flex items-start justify-between gap-[var(--sp-2)]">
                            <div class="text-sm font-medium text-[var(--color-text)]">{{ $pendaftaran->pelatihan->nama }}</div>
                            <x-status-badge :status="$badgeStatus" />
                        </div>
                        <div class="mt-[var(--sp-1)] text-sm text-[var(--color-muted)]">
                            {{ $pendaftaran->pelatihan->tanggal_mulai->translatedFormat('d M Y') }} - {{ $pendaftaran->pelatihan->tanggal_selesai->translatedFormat('d M Y') }}
                        </div>
                        @if ($pendaftaran->status_verifikasi === 'ditolak' && $pendaftaran->alasan_penolakan)
                            <div class="mt-[var(--sp-2)] p-[var(--sp-3)] tone-danger rounded-[var(--radius-btn)] border border-[var(--color-line)]">
                                <p class="text-xs font-semibold text-[var(--color-danger)]">Alasan Penolakan:</p>
                                <p class="text-xs text-[var(--color-danger)] mt-[var(--sp-1)]">{{ $pendaftaran->alasan_penolakan }}</p>
                            </div>
                        @endif
                        @if ($pendaftaran->status_verifikasi === 'pending')
                            <div class="mt-[var(--sp-2)] flex items-center gap-[var(--sp-3)]">
                                <a href="{{ route('pendaftarans.edit', $pendaftaran) }}" class="text-sm text-[var(--color-primary)] hover:opacity-75">Ubah</a>
                                <form action="{{ route('pendaftarans.destroy', $pendaftaran) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pendaftaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-[var(--color-danger)] hover:opacity-75">Batalkan</button>
                                </form>
                            </div>
                        @elseif ($pendaftaran->status_verifikasi === 'diverifikasi' && $pendaftaran->pelatihan->sudahSelesai())
                            <div class="mt-[var(--sp-2)] flex flex-col gap-[var(--sp-2)]">
                                @if ($pendaftaran->isDiverifikasi() && $pendaftaran->isHadir() && $pendaftaran->isPelatihanSelesai())
                                    <a href="{{ route('pendaftarans.sertifikat', $pendaftaran) }}" class="text-sm text-[var(--color-primary)] hover:opacity-75">Unduh Sertifikat</a>
                                @endif
                                @if ($pendaftaran->tiyasResponse()->exists())
                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-white rounded" style="background-color: var(--color-success);">Evaluasi sudah diisi</span>
                                @elseif ($pendaftaran->isHadir())
                                    <a href="{{ route('tiyas.form', $pendaftaran) }}" class="text-sm text-[var(--color-primary)] hover:opacity-75">Isi Evaluasi TIYAS</a>
                                @else
                                    <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">Evaluasi dibuka setelah kamu absen QR hadir.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Tampilan tabel untuk sm ke atas: wrapper tabel putih sendiri --}}
            <div class="hidden sm:block bg-white shadow rounded-[var(--radius-card)] overflow-hidden">
                <table class="min-w-full divide-y divide-[var(--color-line)]">
                    <thead class="bg-[var(--color-bg)]">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Pelatihan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="tabel-institusi divide-y divide-[var(--color-line)]">
                        @foreach ($pendaftarans as $pendaftaran)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-[var(--color-text)]">{{ $pendaftaran->pelatihan->nama }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--color-muted)]">
                                    {{ $pendaftaran->pelatihan->tanggal_mulai->translatedFormat('d M Y') }} - {{ $pendaftaran->pelatihan->tanggal_selesai->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusMap = [
                                            'pending' => 'pending',
                                            'diverifikasi' => 'approved',
                                            'ditolak' => 'rejected',
                                        ];
                                        $badgeStatus = $statusMap[$pendaftaran->status_verifikasi] ?? 'pending';
                                    @endphp
                                    <x-status-badge :status="$badgeStatus" />
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    @if ($pendaftaran->status_verifikasi === 'pending')
                                        <div class="inline-flex items-center gap-[var(--sp-3)]">
                                            <a href="{{ route('pendaftarans.edit', $pendaftaran) }}" class="text-[var(--color-primary)] hover:opacity-75">Ubah</a>
                                            <form action="{{ route('pendaftarans.destroy', $pendaftaran) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan pendaftaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-[var(--color-danger)] hover:opacity-75">Batalkan</button>
                                            </form>
                                        </div>
                                    @elseif ($pendaftaran->status_verifikasi === 'diverifikasi' && $pendaftaran->pelatihan->sudahSelesai())
                                        <div class="inline-flex items-center gap-[var(--sp-3)]">
                                            @if ($pendaftaran->isDiverifikasi() && $pendaftaran->isHadir() && $pendaftaran->isPelatihanSelesai())
                                                <a href="{{ route('pendaftarans.sertifikat', $pendaftaran) }}" class="text-[var(--color-primary)] hover:opacity-75">Unduh Sertifikat</a>
                                            @endif
                                            @if ($pendaftaran->tiyasResponse()->exists())
                                                <span class="inline-block px-2 py-1 text-xs font-semibold text-white rounded" style="background-color: var(--color-success);">Evaluasi sudah diisi</span>
                                            @elseif ($pendaftaran->isHadir())
                                                <a href="{{ route('tiyas.form', $pendaftaran) }}" class="text-[var(--color-primary)] hover:opacity-75">Isi Evaluasi TIYAS</a>
                                            @else
                                                <p class="text-xs" style="color: var(--color-text); opacity: 0.6;">Evaluasi dibuka setelah kamu absen QR hadir.</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-[var(--color-muted)]">-</span>
                                    @endif
                                </td>
                            </tr>
                            @if ($pendaftaran->status_verifikasi === 'ditolak' && $pendaftaran->alasan_penolakan)
                                <tr class="tone-danger">
                                    <td colspan="4" class="px-6 py-4">
                                        <p class="text-xs font-semibold text-[var(--color-danger)] mb-[var(--sp-1)]">Alasan Penolakan:</p>
                                        <p class="text-xs text-[var(--color-danger)]">{{ $pendaftaran->alasan_penolakan }}</p>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    </div>
</x-app-layout>
