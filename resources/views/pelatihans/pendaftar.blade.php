<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Pendaftar: {{ $pelatihan->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-[var(--color-text)]">{{ $pelatihan->nama }}</h1>
                        <p class="mt-1 text-sm text-[var(--color-muted)]">
                            {{ $pelatihan->tanggal_mulai->translatedFormat('d M Y') }} - {{ $pelatihan->tanggal_selesai->translatedFormat('d M Y') }}
                            &middot; {{ $pelatihan->lokasi }}
                            &middot; {{ $pelatihan->metode->label() }}
                        </p>
                        <p class="mt-1 text-sm text-[var(--color-muted)]">
                            Kuota: {{ $pelatihan->jumlahPendaftar() }} / {{ $pelatihan->kuota }}
                        </p>
                        <div class="mt-4 flex gap-3 flex-wrap">
                            <a href="{{ route('pelatihan.presensi', $pelatihan) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)]">
                                <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10.5 1.5H5.75A2.25 2.25 0 003.5 3.75v12.5A2.25 2.25 0 005.75 18.5h8.5a2.25 2.25 0 002.25-2.25V6.5m-11-3v3m8-3v3m-8 3.75h8m-8 3h8m-8 3h5" />
                                </svg>
                                Presensi
                            </a>
                            <a href="{{ route('pelatihan.pengumuman.index', $pelatihan) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2" style="background-color: var(--color-primary);">
                                <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                Pengumuman
                            </a>
                            <a href="{{ route('pelatihan.pendaftar.export', $pelatihan) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2" style="background-color: var(--color-primary);">
                                <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                                Unduh CSV
                            </a>
                            <a href="{{ route('pelatihan.kehadiran.export', $pelatihan) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 w-full md:w-auto" style="background-color: var(--color-primary);">
                                <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                                Unduh Rekap Kehadiran (CSV)
                            </a>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('panitia.dashboard') }}" class="inline-flex items-center text-sm text-[var(--color-muted)] hover:text-[var(--color-text)]">
                                <svg class="mr-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                                </svg>
                                Kembali ke Rekap Panitia
                            </a>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 rounded-md tone-success p-4 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($pendaftarans->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-[var(--color-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-[var(--color-text)]">Belum ada pendaftar</h3>
                            <p class="mt-1 text-sm text-[var(--color-muted)]">Belum ada peserta yang mendaftar pada pelatihan ini.</p>
                        </div>
                    @else
                        @php
                            $jumlahDiverifikasi = $pendaftarans->where('status_verifikasi', 'diverifikasi')->count();
                            $jumlahHadir = $pendaftarans->where('status_verifikasi', 'diverifikasi')->filter(fn($p) => $p->hadir_at !== null)->count();
                        @endphp
                        <div class="mb-4 p-4 rounded-md tone-info border">
                            <p class="text-sm">
                                <strong>Ringkasan Kehadiran:</strong> {{ $jumlahHadir }} dari {{ $jumlahDiverifikasi }} peserta terverifikasi sudah hadir
                            </p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[var(--color-line)]">
                                <thead class="bg-[var(--color-bg)]">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Peserta</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Kontak</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Profesi / Instansi</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Kehadiran</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-[var(--color-muted)] uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="tabel-institusi bg-white divide-y divide-[var(--color-line)]">
                                    @foreach ($pendaftarans as $pendaftaran)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-[var(--color-text)]">{{ $pendaftaran->data_diri['nama'] ?? '-' }}</div>
                                                <div class="text-sm text-[var(--color-muted)]">NIK: {{ $pendaftaran->data_diri['nik'] ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--color-muted)]">
                                                {{ $pendaftaran->data_diri['kontak'] ?? '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[var(--color-muted)]">
                                                <div>{{ $pendaftaran->data_diri['profesi'] ?? '-' }}</div>
                                                <div class="text-[var(--color-muted)]">{{ $pendaftaran->data_diri['instansi'] ?? '-' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if ($pendaftaran->isDiverifikasi())
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full tone-success">Terverifikasi</span>
                                                @elseif ($pendaftaran->isDitolak())
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full tone-danger">Ditolak</span>
                                                    @if ($pendaftaran->alasan_penolakan)
                                                        <p class="mt-1 text-xs text-[var(--color-muted)] max-w-xs">{{ Str::limit($pendaftaran->alasan_penolakan, 60) }}</p>
                                                    @endif
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full tone-warning">Belum Diverifikasi</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if ($pendaftaran->hadir_at)
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full tone-success">
                                                        Hadir {{ $pendaftaran->hadir_at->format('H:i d M') }}
                                                    </span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full tone-neutral">Belum</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                @if ($pendaftaran->isPending())
                                                    <form action="{{ route('pendaftarans.verifikasi', $pendaftaran) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)]">
                                                            Verifikasi
                                                        </button>
                                                    </form>

                                                    <button type="button" onclick="document.getElementById('tolak-modal-{{ $pendaftaran->id }}').showModal()" class="ml-2 inline-flex items-center px-3 py-1.5 border border-[var(--color-line)] text-sm font-medium rounded-md shadow-sm text-[var(--color-text)] bg-white hover:bg-[var(--color-bg)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-danger)]">
                                                        Tolak
                                                    </button>

                                                    <dialog id="tolak-modal-{{ $pendaftaran->id }}" class="rounded-lg shadow-xl p-0 backdrop:bg-black/50">
                                                        <form method="POST" action="{{ route('pendaftarans.tolak', $pendaftaran) }}" class="p-6">
                                                            @csrf
                                                            @method('PATCH')
                                                            <h3 class="text-lg font-medium text-[var(--color-text)] mb-4">Tolak Pendaftaran</h3>
                                                            <p class="text-sm text-[var(--color-muted)] mb-4">Anda akan menolak pendaftaran <strong>{{ $pendaftaran->data_diri['nama'] ?? 'peserta' }}</strong>.</p>
                                                            <div class="mb-4">
                                                                <label for="alasan_penolakan_{{ $pendaftaran->id }}" class="block text-sm font-medium text-[var(--color-text)]">Alasan Penolakan <span class="text-[var(--color-danger)]">*</span></label>
                                                                <textarea name="alasan_penolakan" id="alasan_penolakan_{{ $pendaftaran->id }}" rows="3" required class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-danger)] focus:ring-[var(--color-danger)] sm:text-sm border px-3 py-2" placeholder="Tuliskan alasan penolakan..."></textarea>
                                                                @error('alasan_penolakan')
                                                                    <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="flex justify-end space-x-3">
                                                                <button type="button" onclick="this.closest('dialog').close()" class="inline-flex items-center px-4 py-2 border border-[var(--color-line)] shadow-sm text-sm font-medium rounded-md text-[var(--color-text)] bg-white hover:bg-[var(--color-bg)]">Batal</button>
                                                                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-[var(--color-danger)] hover:opacity-90">Tolak Pendaftaran</button>
                                                            </div>
                                                        </form>
                                                    </dialog>
                                                @else
                                                    <span class="text-sm text-[var(--color-muted)]">
                                                        {{ $pendaftaran->verified_at ? $pendaftaran->verified_at->translatedFormat('d M Y H:i') : '' }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $pendaftarans->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
