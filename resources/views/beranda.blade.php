<x-app-layout>
    <x-slot name="header">
        <!-- Hero Section dalam Band dengan Padding sejajar Navigation -->
        <div class="text-left" data-hero-section>
            <!-- Badge Pil Kecil -->
            <div class="inline-block mb-4" data-reveal data-reveal-delay="0">
                <span class="inline-block px-3 py-1 text-xs font-medium rounded-full border border-white/50 text-white">
                    Balai Pelatihan Kesehatan DIY
                </span>
            </div>

            <!-- H1 + Paragraf wrapper -->
            <div class="max-w-2xl">
                <!-- H1 Hero -->
                <h1 class="text-3xl sm:text-4xl font-semibold leading-tight mb-4 text-white" data-reveal data-reveal-delay="1">
                    Pelatihan kesehatan Bapelkes DIY, dari daftar sampai sertifikat.
                </h1>

                <!-- Paragraf Deskripsi -->
                <p class="text-base sm:text-lg mb-8 leading-relaxed band-sub" data-reveal data-reveal-delay="2">
                    Lihat jadwal pelatihan, daftar, cetak kartu peserta, dan unduh sertifikat dari satu portal.
                </p>
            </div>

            <!-- Tombol CTA -->
            <div class="flex flex-col sm:flex-row gap-3 flex-wrap" data-reveal data-reveal-delay="3">
                @auth
                    @if (auth()->user()->isStaf())
                        <!-- Tombol Utama untuk Staf -->
                        <a href="{{ route('panitia.dashboard') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm transition-all duration-120 hover:opacity-90 active:scale-[0.97] focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)] bg-[var(--color-gold-soft)] text-[var(--color-text)]">
                            Rekap Panitia
                        </a>
                        <!-- Tombol Sekunder untuk Staf -->
                        <a href="{{ route('pelatihans.index') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm border border-white/50 text-white transition-all duration-120 hover:bg-white/10 active:scale-[0.97] focus:ring-2 focus:ring-offset-2 focus:ring-white/50">
                            Kelola Pelatihan
                        </a>
                    @else
                        <!-- Tombol Utama untuk Peserta -->
                        <a href="{{ route('pelatihan.katalog') }}" data-ripple class="inline-block px-6 py-3 rounded-full font-semibold text-sm transition-all duration-120 hover:opacity-90 active:scale-[0.97] focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)] bg-[var(--color-gold-soft)] text-[var(--color-text)]">
                            Lihat Katalog
                        </a>
                        <!-- Tombol Sekunder untuk Peserta -->
                        <a href="{{ route('pendaftarans.index') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm border border-white/50 text-white transition-all duration-120 hover:bg-white/10 active:scale-[0.97] focus:ring-2 focus:ring-offset-2 focus:ring-white/50">
                            Pendaftaran Saya
                        </a>
                    @endif
                @else
                    <!-- Tombol untuk Tamu -->
                    <a href="{{ route('pelatihan.katalog') }}" data-ripple class="inline-block px-6 py-3 rounded-full font-semibold text-sm transition-all duration-120 hover:opacity-90 active:scale-[0.97] focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)] bg-[var(--color-gold-soft)] text-[var(--color-text)]">
                        Lihat Katalog
                    </a>
                    <a href="{{ route('register') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm border border-white/50 text-white transition-all duration-120 hover:bg-white/10 active:scale-[0.97] focus:ring-2 focus:ring-offset-2 focus:ring-white/50">
                        Daftar Akun
                    </a>
                    <!-- Tautan kecil "Sudah punya akun? Masuk" -->
                    <div class="pt-2 sm:pt-0">
                        <a href="{{ route('login') }}" class="text-sm text-white/80 hover:text-white transition-colors">
                            Sudah punya akun? <span class="font-medium">Masuk</span>
                        </a>
                    </div>
                @endauth
            </div>

            <!-- BAGIAN 1: Strip Angka Menyatu dengan Band (hanya tamu) -->
            @guest
                <div data-reveal class="mt-10" data-strip-stats>
                    @php
                        $showStats = true;
                        $statCount = 4;
                        if ($stats['pelatihan_dibuka'] == 0) {
                            $showStats = true;
                            $statCount = 3;
                        }
                    @endphp
                    <div class="grid gap-px" :class="$statCount === 3 ? 'grid-cols-2 md:grid-cols-3' : 'grid-cols-2 md:grid-cols-4'" style="background-color: var(--color-line);">
                        <!-- Pelatihan Dibuka -->
                        <div class="py-4 px-4 text-left" style="background-color: var(--color-surface);">
                            @if ($stats['pelatihan_dibuka'] == 0)
                                <div class="text-3xl font-semibold text-white opacity-70" data-count-to="0">
                                    0
                                </div>
                                <p class="text-xs text-white mt-1" style="color: var(--color-line);">Pelatihan dibuka</p>
                                <p class="text-xs text-white/70">belum ada</p>
                            @else
                                <div class="text-3xl font-semibold text-white" data-count-to="{{ $stats['pelatihan_dibuka'] }}">
                                    {{ $stats['pelatihan_dibuka'] }}
                                </div>
                                <p class="text-xs text-white mt-1 band-sub">Pelatihan dibuka</p>
                            @endif
                        </div>

                        <!-- Garis Pemisah (kiri sel ke-2) -->
                        <!-- Total Pelatihan Pernah -->
                        <div class="py-4 px-4 text-left border-l border-white/20" style="background-color: var(--color-surface);">
                            @if ($stats['total_pelatihan_pernah'] == 0)
                                <div class="text-3xl font-semibold text-white opacity-70" data-count-to="0">
                                    0
                                </div>
                                <p class="text-xs text-white mt-1" style="color: var(--color-line);">Total pelatihan</p>
                                <p class="text-xs text-white/70">belum ada</p>
                            @else
                                <div class="text-3xl font-semibold text-white" data-count-to="{{ $stats['total_pelatihan_pernah'] }}">
                                    {{ $stats['total_pelatihan_pernah'] }}
                                </div>
                                <p class="text-xs text-white mt-1 band-sub">Total pelatihan</p>
                            @endif
                        </div>

                        <!-- HP: garis atas untuk baris ke-2 -->
                        <!-- Peserta Terverifikasi (sel ke-1 baris ke-2) -->
                        <div class="py-4 px-4 text-left md:border-l md:border-white/20 border-t md:border-t-0 border-white/20" style="background-color: var(--color-surface);">
                            @if ($stats['peserta_terverifikasi'] == 0)
                                <div class="text-3xl font-semibold text-white opacity-70" data-count-to="0">
                                    0
                                </div>
                                <p class="text-xs text-white mt-1" style="color: var(--color-line);">Peserta terverifikasi</p>
                                <p class="text-xs text-white/70">belum ada</p>
                            @else
                                <div class="text-3xl font-semibold text-white" data-count-to="{{ $stats['peserta_terverifikasi'] }}">
                                    {{ $stats['peserta_terverifikasi'] }}
                                </div>
                                <p class="text-xs text-white mt-1 band-sub">Peserta terverifikasi</p>
                            @endif
                        </div>

                        <!-- Sisa Kuota Total (hanya tampil kalau pelatihan_dibuka > 0) -->
                        @if ($stats['pelatihan_dibuka'] > 0)
                            <div class="py-4 px-4 text-left border-l border-white/20 md:border-t-0 border-t md:border-t-0 border-white/20" style="background-color: var(--color-surface);">
                                @if ($stats['sisa_kuota_total'] == 0)
                                    <div class="text-3xl font-semibold text-white opacity-70" data-count-to="0">
                                        0
                                    </div>
                                    <p class="text-xs text-white mt-1" style="color: var(--color-line);">Sisa kuota dibuka</p>
                                    <p class="text-xs text-white/70">belum ada</p>
                                @else
                                    <div class="text-3xl font-semibold text-white" data-count-to="{{ $stats['sisa_kuota_total'] }}">
                                        {{ $stats['sisa_kuota_total'] }}
                                    </div>
                                    <p class="text-xs text-white mt-1 band-sub">Sisa kuota dibuka</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endguest
        </div>
    </x-slot>

    <!-- Isi Halaman (di luar band) -->
    <div style="background-color: var(--color-bg);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            @guest
                <!-- BAGIAN 2: Search Bar Menyatu dengan Daftar Pelatihan (tamu) -->
                <!-- Pelatihan yang Sedang Dibuka -->
                <div data-reveal data-reveal-delay="2" class="mb-12" data-section="training-open">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 md:gap-6 mb-6">
                        <h2 class="text-2xl font-bold" style="color: var(--color-text);">
                            Pelatihan yang sedang dibuka
                        </h2>
                        <form action="{{ route('pelatihan.katalog') }}" method="GET" class="w-full md:w-80">
                            <label for="q-guest" class="sr-only">Cari pelatihan</label>
                            <div class="relative">
                                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-muted);" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.35-4.35"></path>
                                </svg>
                                <input 
                                    id="q-guest"
                                    type="text" 
                                    name="q" 
                                    placeholder="Cari nama pelatihan" 
                                    class="w-full pl-12 pr-12 py-3 rounded-full border focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]" 
                                    style="border-color: var(--color-line);"
                                >
                                <button 
                                    type="submit"
                                    aria-label="Cari pelatihan"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 p-2 rounded-full text-white transition-opacity hover:opacity-75 active:scale-95"
                                    style="background-color: var(--color-primary);"
                                >
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.35-4.35"></path>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>

                    @if ($pelatihanDibuka->count() > 0)
                        <!-- Chip Filter -->
                        @php
                            $metodes = $pelatihanDibuka->pluck('metode')->unique();
                        @endphp
                        @if ($metodes->count() > 1)
                            <div x-data="{ filter: 'semua' }" class="mb-6 flex flex-wrap gap-2">
                                <button @click="filter = 'semua'" :class="{ 'opacity-100': filter === 'semua', 'opacity-50': filter !== 'semua' }" class="px-4 py-2 rounded-full font-semibold text-sm transition-all duration-200 active:scale-[0.97]" style="background-color: var(--color-primary); color: white;">
                                    Semua
                                </button>
                                @foreach ($metodes as $metode)
                                    <button @click="filter = '{{ $metode->value }}'" :class="{ 'opacity-100': filter === '{{ $metode->value }}', 'opacity-50': filter !== '{{ $metode->value }}' }" class="px-4 py-2 rounded-full font-semibold text-sm transition-all duration-200 active:scale-[0.97]" style="background-color: var(--color-primary); color: white;">
                                        {{ $metode->label() }}
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="mb-6 overflow-x-auto snap-x snap-mandatory md:overflow-x-hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:grid">
                                @foreach ($pelatihanDibuka as $index => $pelatihan)
                                    <div data-reveal data-reveal-delay="{{ $index }}" data-training-card :class="{ 'hidden': filter !== 'semua' && filter !== '{{ $pelatihan->metode->value }}' }" class="flex-shrink-0 md:flex-shrink w-[85%] md:w-full p-6 rounded-lg border relative overflow-hidden transition-all duration-200 hover:translate-y-[-2px] hover:shadow-lg active:scale-[0.98] snap-center" style="background-color: white; border-color: var(--color-line);">
                                        <!-- Stretched Link ke Detail -->
                                        <a href="{{ route('pelatihan.detail', $pelatihan) }}" class="absolute inset-0 z-0" aria-label="Detail {{ $pelatihan->nama }}"></a>

                                        <!-- Content (z-10 agar bisa diklik) -->
                                        <div class="relative z-10">
                                        <!-- Nama Pelatihan + Arrow -->
                                        <div class="flex justify-between items-start mb-2 group">
                                            <h3 class="text-lg font-bold flex-1" style="color: var(--color-text);">
                                                {{ $pelatihan->nama }}
                                            </h3>
                                            <span class="ml-2 transition-transform duration-200 group-hover:translate-x-1" style="color: var(--color-primary);">
                                                →
                                            </span>
                                        </div>

                                        <!-- Tanggal -->
                                        <p class="text-sm mb-2" style="color: var(--color-muted);">
                                            <span style="font-weight: 500;">Tanggal:</span> 
                                            {{ $pelatihan->tanggal_mulai?->format('d M Y') ?? '-' }}
                                        </p>

                                        <!-- Lokasi -->
                                        <p class="text-sm mb-2" style="color: var(--color-muted);">
                                            <span style="font-weight: 500;">Lokasi:</span> 
                                            {{ $pelatihan->lokasi ?? '-' }}
                                        </p>

                                        <!-- Metode -->
                                        <p class="text-sm mb-4" style="color: var(--color-muted);">
                                            <span style="font-weight: 500;">Metode:</span> 
                                            {{ $pelatihan->metode->label() }}
                                        </p>

                                        <!-- Kuota Bar dengan Animasi Fill -->
                                        @php
                                            $sisa = $pelatihan->sisaKuota();
                                            $warna = $sisa > 10 ? 'var(--color-success)' : ($sisa > 0 ? 'var(--color-warning)' : 'var(--color-danger)');
                                            $persen = ($pelatihan->kuota - $sisa) / $pelatihan->kuota * 100;
                                        @endphp
                                        <div class="mb-4 p-3 rounded-lg" style="background-color: var(--color-bg);" data-quota-persen="{{ round($persen, 2) }}">
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="text-sm font-medium" style="color: var(--color-text);">
                                                    Sisa Kuota
                                                </span>
                                                <span class="text-sm font-bold" style="color: {{ $warna }};">
                                                    {{ $sisa }} dari {{ $pelatihan->kuota }}
                                                </span>
                                            </div>
                                            <!-- Bar Kuota dengan animasi fill -->
                                            <div class="h-1.5 rounded-full overflow-hidden" style="background-color: color-mix(in srgb, {{ $warna }} 20%, white);">
                                                <div class="h-full transition-all duration-700" style="background-color: {{ $warna }}; width: 0%;" data-quota-fill></div>
                                            </div>
                                        </div>

                                        <!-- Tombol Detail (untuk aksesibilitas) -->
                                        <a href="{{ route('pelatihan.detail', $pelatihan) }}" class="stretched-link relative z-20 inline-block w-full text-center px-4 py-2 rounded-full font-semibold text-sm text-white transition-all duration-120 active:scale-[0.97] focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)]" style="background-color: var(--color-primary);">
                                            Lihat detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                            </div>
                        </div>
                    @else
                        <div class="p-8 rounded-lg text-center" style="background-color: white; border: 1px solid var(--color-line);">
                            <div class="mb-4 flex justify-center">
                                <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-muted);">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </div>
                            <p class="mb-4" style="color: var(--color-text); font-weight: 500;">
                                Belum ada pelatihan yang dibuka.
                            </p>
                            <a href="{{ route('pelatihan.katalog') }}" class="inline-block px-4 py-2 rounded-full font-semibold text-sm text-white transition-colors hover:opacity-90" style="background-color: var(--color-primary);">
                                Lihat riwayat pelatihan
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Segera Dimulai -->
                @if ($segaraDimulai->count() > 0)
                    <div data-reveal data-reveal-delay="3" class="mb-12">
                        <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                            Segera dimulai
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach ($segaraDimulai as $pelatihan)
                                <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                                    <h3 class="text-lg font-bold mb-2" style="color: var(--color-text);">
                                        {{ $pelatihan->nama }}
                                    </h3>
                                    <p class="text-sm mb-4" style="color: var(--color-muted);">
                                        <span style="font-weight: 500;">Dimulai:</span> 
                                        {{ $pelatihan->tanggal_mulai->format('d M Y') }}
                                        @php $hariLagi = now()->diffInDays($pelatihan->tanggal_mulai) @endphp
                                        @if ($hariLagi >= 0)
                                            <br><span style="font-size: 0.875rem;">dalam {{ $hariLagi }} hari</span>
                                        @endif
                                    </p>
                                    <a href="{{ route('pelatihan.detail', $pelatihan) }}" class="inline-block w-full text-center px-4 py-2 rounded-full font-semibold text-sm text-white transition-colors hover:opacity-90" style="background-color: var(--color-primary);">
                                        Lihat detail
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- BAGIAN 3: Yang Kamu Dapat dengan Ikon Seragam -->
                <div data-reveal data-reveal-delay="4" class="mb-12">
                    <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                        Yang kamu dapat di portal ini
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Daftar Online -->
                        <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: var(--color-primary-soft);">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                        <rect x="8" y="2" width="8" height="4" rx="1"/>
                                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                        <path d="m9 14 2 2 4-4"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold mb-2" style="color: var(--color-text);">
                                        Daftar online
                                    </h3>
                                    <p style="color: var(--color-muted);">
                                        Daftar pelatihan kapan saja dengan mudah melalui portal.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Kartu Peserta -->
                        <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: var(--color-primary-soft);">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                                        <circle cx="9" cy="11" r="2"/>
                                        <path d="M15 9h3M15 13h3M6.5 17c.5-1.7 1.7-2.5 2.5-2.5s2 .8 2.5 2.5"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold mb-2" style="color: var(--color-text);">
                                        Kartu peserta
                                    </h3>
                                    <p style="color: var(--color-muted);">
                                        Cetak kartu peserta untuk menunjukkan identitas saat pelatihan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Presensi -->
                        <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: var(--color-primary-soft);">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                                        <path d="M16 2v4M8 2v4M3 10h18"/>
                                        <path d="m9 16 2 2 4-4"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold mb-2" style="color: var(--color-text);">
                                        Presensi
                                    </h3>
                                    <p style="color: var(--color-muted);">
                                        Pantau kehadiran kamu secara real-time di dashboard.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Sertifikat dan TIYAS -->
                        <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: var(--color-primary-soft);">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                        <circle cx="12" cy="9" r="6"/>
                                        <path d="M8.5 14 7 22l5-3 5 3-1.5-8"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold mb-2" style="color: var(--color-text);">
                                        Sertifikat dan TIYAS
                                    </h3>
                                    <p style="color: var(--color-muted);">
                                        Unduh sertifikat dan tes TIYAS setelah menyelesaikan pelatihan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cara Mendaftar -->
                <div data-reveal data-reveal-delay="5" class="mb-12" data-section="registration-steps">
                    <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                        Cara mendaftar
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                        <!-- Garis Penghubung (hanya di md dan atas) -->
                        <div class="hidden md:block absolute top-4 left-0 right-0 h-0.5" style="background-color: var(--color-line);"></div>
                        
                        <!-- Langkah 1 -->
                        <div data-step="1" class="relative">
                            <div class="flex items-center mb-4">
                                <span class="relative z-10 inline-block w-8 h-8 rounded-full font-bold text-sm flex items-center justify-center text-white mr-3 transition-colors duration-300" style="background-color: var(--color-accent);" data-step-number>
                                    1
                                </span>
                                <h3 class="text-lg font-bold" style="color: var(--color-text);">
                                    Daftar akun
                                </h3>
                            </div>
                            <p style="color: var(--color-muted); border-top: 1px solid var(--color-line); padding-top: 1rem;">
                                Buat akun peserta kamu dengan email dan password yang aman.
                            </p>
                        </div>

                        <!-- Langkah 2 -->
                        <div data-step="2" class="relative">
                            <div class="flex items-center mb-4">
                                <span class="relative z-10 inline-block w-8 h-8 rounded-full font-bold text-sm flex items-center justify-center text-white mr-3 transition-colors duration-300" style="background-color: var(--color-accent);" data-step-number>
                                    2
                                </span>
                                <h3 class="text-lg font-bold" style="color: var(--color-text);">
                                    Pilih pelatihan
                                </h3>
                            </div>
                            <p style="color: var(--color-muted); border-top: 1px solid var(--color-line); padding-top: 1rem;">
                                Jelajahi katalog pelatihan dan pilih yang sesuai dengan kebutuhan kamu.
                            </p>
                        </div>

                        <!-- Langkah 3 -->
                        <div data-step="3" class="relative">
                            <div class="flex items-center mb-4">
                                <span class="relative z-10 inline-block w-8 h-8 rounded-full font-bold text-sm flex items-center justify-center text-white mr-3 transition-colors duration-300" style="background-color: var(--color-accent);" data-step-number>
                                    3
                                </span>
                                <h3 class="text-lg font-bold" style="color: var(--color-text);">
                                    Ikuti dan selesaikan
                                </h3>
                            </div>
                            <p style="color: var(--color-muted); border-top: 1px solid var(--color-line); padding-top: 1rem;">
                                Ikuti pelatihan, cetak kartu, dan unduh sertifikat dari dashboard.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tanya Jawab -->
                <div data-reveal data-reveal-delay="6" class="mb-12" data-section="faq">
                    <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                        Pertanyaan yang sering diajukan
                    </h2>

                    <div class="space-y-3">
                        <!-- FAQ 1 -->
                        <div x-data="{ open: false }" class="rounded-lg border p-4" style="background-color: white; border-color: var(--color-line);">
                            <button 
                                @click="open = !open" 
                                class="w-full text-left flex items-center justify-between py-2 font-semibold transition-colors"
                                style="color: var(--color-text);"
                            >
                                <span>Bagaimana cara mendaftar pelatihan?</span>
                                <span x-show="!open" class="transition-transform duration-300">+</span>
                                <span x-show="open" class="transition-transform duration-300" style="transform: rotate(45deg);">+</span>
                            </button>
                            <div x-collapse x-show="open" class="mt-4 pt-4 border-t text-sm" style="border-color: var(--color-line); color: var(--color-muted);">
                                Kunjungi halaman katalog pelatihan, pilih pelatihan yang ingin kamu ikuti, dan klik tombol Daftar. Kamu akan diminta untuk melengkapi data diri sebelum pendaftaran dikonfirmasi.
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div x-data="{ open: false }" class="rounded-lg border p-4" style="background-color: white; border-color: var(--color-line);">
                            <button 
                                @click="open = !open" 
                                class="w-full text-left flex items-center justify-between py-2 font-semibold transition-colors"
                                style="color: var(--color-text);"
                            >
                                <span>Berapa biaya untuk mengikuti pelatihan?</span>
                                <span x-show="!open" class="transition-transform duration-300">+</span>
                                <span x-show="open" class="transition-transform duration-300" style="transform: rotate(45deg);">+</span>
                            </button>
                            <div x-collapse x-show="open" class="mt-4 pt-4 border-t text-sm" style="border-color: var(--color-line); color: var(--color-muted);">
                                Informasi mengenai biaya pelatihan dapat ditanyakan langsung ke panitia. Hubungi kami di bapelkes@jogjaprov.go.id atau telepon 0274 497253.
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div x-data="{ open: false }" class="rounded-lg border p-4" style="background-color: white; border-color: var(--color-line);">
                            <button 
                                @click="open = !open" 
                                class="w-full text-left flex items-center justify-between py-2 font-semibold transition-colors"
                                style="color: var(--color-text);"
                            >
                                <span>Bagaimana cara tahu apakah saya diterima?</span>
                                <span x-show="!open" class="transition-transform duration-300">+</span>
                                <span x-show="open" class="transition-transform duration-300" style="transform: rotate(45deg);">+</span>
                            </button>
                            <div x-collapse x-show="open" class="mt-4 pt-4 border-t text-sm" style="border-color: var(--color-line); color: var(--color-muted);">
                                Panitia akan memverifikasi pendaftaran kamu. Kamu akan menerima notifikasi di dashboard ketika status pendaftaran berubah.
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div x-data="{ open: false }" class="rounded-lg border p-4" style="background-color: white; border-color: var(--color-line);">
                            <button 
                                @click="open = !open" 
                                class="w-full text-left flex items-center justify-between py-2 font-semibold transition-colors"
                                style="color: var(--color-text);"
                            >
                                <span>Bagaimana cara mengunduh sertifikat?</span>
                                <span x-show="!open" class="transition-transform duration-300">+</span>
                                <span x-show="open" class="transition-transform duration-300" style="transform: rotate(45deg);">+</span>
                            </button>
                            <div x-collapse x-show="open" class="mt-4 pt-4 border-t text-sm" style="border-color: var(--color-line); color: var(--color-muted);">
                                Setelah pelatihan selesai dan kamu hadir penuh, sertifikat akan tersedia di dashboard kamu. Klik tombol Unduh Sertifikat dari menu pendaftaran kamu.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lokasi dan Kontak -->
                <div data-reveal data-reveal-delay="7" class="mb-12" data-section="lokasi">
                    <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                        Lokasi dan Kontak
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Foto Gedung -->
                        <div>
                            <img src="{{ asset('images/gedung-saraswati.jpeg') }}" alt="Gedung Saraswati Bapelkes" class="w-full h-64 object-cover rounded-xl" loading="lazy">
                        </div>

                        <!-- Informasi Kontak -->
                        <div class="flex flex-col justify-center space-y-4">
                            <div>
                                <p class="text-sm font-medium mb-1" style="color: var(--color-muted);">
                                    Alamat
                                </p>
                                <p style="color: var(--color-text);">
                                    Jl. Raya Solo km 12,8, Tirtomartani, Kalasan, Sleman
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium mb-2" style="color: var(--color-muted);">
                                    Hubungi Kami
                                </p>
                                <div class="space-y-2">
                                    <a href="mailto:bapelkes@jogjaprov.go.id" data-copy class="inline-block px-4 py-2 rounded-full font-semibold text-sm transition-all duration-120 active:scale-[0.97]" style="background-color: var(--color-bg); color: var(--color-text);">
                                        bapelkes@jogjaprov.go.id
                                    </a>
                                    <br>
                                    <a href="tel:+627****7253" data-copy class="inline-block px-4 py-2 rounded-full font-semibold text-sm transition-all duration-120 active:scale-[0.97]" style="background-color: var(--color-bg); color: var(--color-text);">
                                        0274 497253
                                    </a>
                                </div>
                            </div>

                            <div>
                                <a href="https://www.google.com/maps/search/Jl.+Raya+Solo+km+12.8+Tirtomartani+Kalasan+Sleman" target="_blank" rel="noopener" class="inline-block px-6 py-3 rounded-full font-semibold text-sm text-white transition-all duration-120 active:scale-[0.97]" style="background-color: var(--color-primary);">
                                    Buka di Peta
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ajakan Akhir -->
                <div data-reveal data-reveal-delay="8" class="rounded-lg p-8 text-center" style="background-color: var(--color-primary);" data-section="call-to-action-final">
                    <h2 class="text-2xl font-bold mb-4 text-white">
                        Siap ikut pelatihan?
                    </h2>
                    <p class="text-white/90 mb-6">
                        Daftar akun sekarang dan jelajahi berbagai pelatihan yang tersedia.
                    </p>
                    <a href="{{ route('register') }}" class="inline-block px-8 py-3 rounded-full font-semibold text-sm transition-colors" style="background-color: var(--color-gold-soft); color: var(--color-text);">
                        Daftar Akun
                    </a>
                </div>

            @else

                <!-- Untuk Peserta yang Sudah Login: Tampilkan Search dan Pelatihan Dibuka -->
                @if (!auth()->user()->isStaf())
                    <!-- BAGIAN 2: Search Bar Menyatu dengan Pelatihan Peserta -->
                    <!-- Pelatihan yang Sedang Dibuka untuk Peserta -->
                    <div data-reveal class="mb-12">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 md:gap-6 mb-6">
                            <h2 class="text-2xl font-bold" style="color: var(--color-text);">
                                Pelatihan yang sedang dibuka
                            </h2>
                            <form action="{{ route('pelatihan.katalog') }}" method="GET" class="w-full md:w-80">
                                <label for="q-peserta" class="sr-only">Cari pelatihan</label>
                                <div class="relative">
                                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-muted);" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.35-4.35"></path>
                                    </svg>
                                    <input 
                                        id="q-peserta"
                                        type="text" 
                                        name="q" 
                                        placeholder="Cari nama pelatihan" 
                                        class="w-full pl-12 pr-12 py-3 rounded-full border focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)]" 
                                        style="border-color: var(--color-line);"
                                    >
                                    <button 
                                        type="submit"
                                        aria-label="Cari pelatihan"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 p-2 rounded-full text-white transition-opacity hover:opacity-75 active:scale-95"
                                        style="background-color: var(--color-primary);"
                                    >
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <path d="m21 21-4.35-4.35"></path>
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>

                        @if ($pelatihanDibuka->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($pelatihanDibuka as $pelatihan)
                                    <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                                        <!-- Nama Pelatihan -->
                                        <h3 class="text-lg font-bold mb-2" style="color: var(--color-text);">
                                            {{ $pelatihan->nama }}
                                        </h3>

                                        <!-- Tanggal -->
                                        <p class="text-sm mb-2" style="color: var(--color-muted);">
                                            <span style="font-weight: 500;">Tanggal:</span> 
                                            {{ $pelatihan->tanggal_mulai?->format('d M Y') ?? '-' }}
                                        </p>

                                        <!-- Lokasi -->
                                        <p class="text-sm mb-2" style="color: var(--color-muted);">
                                            <span style="font-weight: 500;">Lokasi:</span> 
                                            {{ $pelatihan->lokasi ?? '-' }}
                                        </p>

                                        <!-- Metode -->
                                        <p class="text-sm mb-4" style="color: var(--color-muted);">
                                            <span style="font-weight: 500;">Metode:</span> 
                                            {{ $pelatihan->metode->label() }}
                                        </p>

                                        <!-- Kuota -->
                                        <div class="mb-4 p-3 rounded-lg" style="background-color: var(--color-bg);">
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="text-sm font-medium" style="color: var(--color-text);">
                                                    Sisa Kuota
                                                </span>
                                                @php
                                                    $sisa = $pelatihan->sisaKuota();
                                                    $warna = $sisa > 10 ? 'var(--color-success)' : ($sisa > 0 ? 'var(--color-warning)' : 'var(--color-danger)');
                                                @endphp
                                                <span class="text-sm font-bold" style="color: {{ $warna }};">
                                                    {{ $sisa }} dari {{ $pelatihan->kuota }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Tombol Detail -->
                                        <a href="{{ route('pelatihan.detail', $pelatihan) }}" class="inline-block w-full text-center px-4 py-2 rounded-full font-semibold text-sm text-white transition-colors hover:opacity-90" style="background-color: var(--color-primary);">
                                            Lihat detail
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6 rounded-lg text-center" style="background-color: white; border: 1px solid var(--color-line);">
                                <p style="color: var(--color-muted);">
                                    Belum ada pelatihan yang dibuka.
                                </p>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Pendaftaran Saya untuk Peserta -->
                @if (!auth()->user()->isStaf())
                    <div data-reveal data-reveal-delay="1">
                        <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                            Pendaftaran Saya
                        </h2>
                        <a href="{{ route('pendaftarans.index') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm text-white transition-colors hover:opacity-90" style="background-color: var(--color-primary);">
                            Lihat Pendaftaran
                        </a>
                    </div>
                @endif

            @endguest

        </div>
    </div>

</x-app-layout>
