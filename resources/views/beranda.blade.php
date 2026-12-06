<x-app-layout>
    <x-slot name="header">
        <!-- Hero Section dalam Band dengan Padding sejajar Navigation -->
        <div class="text-center" data-hero-section>
            <!-- Badge Pil Kecil -->
            <div class="inline-block mb-4 mx-auto" data-reveal data-reveal-delay="0">
                <span class="inline-block px-3 py-1 text-xs font-medium rounded-full border border-white/50 text-white">
                    Balai Pelatihan Kesehatan DIY
                </span>
            </div>

            <!-- H1 + Paragraf wrapper -->
            <div class="max-w-3xl mx-auto">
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
            <div class="flex flex-col sm:flex-row gap-3 flex-wrap justify-center" data-reveal data-reveal-delay="3">
                @auth
                    @if (auth()->user()->isStaf())
                        <!-- Tombol Utama untuk Staf -->
                        <a href="{{ route('panitia.dashboard') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm transition-all duration-120 hover:opacity-90 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)] bg-[var(--color-gold-soft)] text-[var(--color-text)]">
                            Rekap Panitia
                        </a>
                        <!-- Tombol Sekunder untuk Staf -->
                        <a href="{{ route('pelatihans.index') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm border border-white/50 text-white transition-all duration-120 hover:bg-white/10 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-white/50">
                            Kelola Pelatihan
                        </a>
                    @else
                        <!-- Tombol Utama untuk Peserta -->
                        <a href="{{ route('pelatihan.katalog') }}" data-ripple class="inline-block px-6 py-3 rounded-full font-semibold text-sm transition-all duration-120 hover:opacity-90 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)] bg-[var(--color-gold-soft)] text-[var(--color-text)]">
                            Lihat Katalog
                        </a>
                        <!-- Tombol Sekunder untuk Peserta -->
                        <a href="{{ route('pendaftarans.index') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm border border-white/50 text-white transition-all duration-120 hover:bg-white/10 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-white/50">
                            Pendaftaran Saya
                        </a>
                    @endif
                @else
                    <!-- Tombol untuk Tamu -->
                    <a href="{{ route('pelatihan.katalog') }}" data-ripple class="inline-block px-6 py-3 rounded-full font-semibold text-sm transition-all duration-120 hover:opacity-90 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)] bg-[var(--color-gold-soft)] text-[var(--color-text)]">
                        Lihat Katalog
                    </a>
                    <a href="{{ route('register') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm border border-white/50 text-white transition-all duration-120 hover:bg-white/10 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-white/50">
                        Daftar Akun
                    </a>
                @endauth
            </div>

            <!-- Tautan kecil "Sudah punya akun? Masuk" untuk Tamu -->
            @guest
                <div class="pt-4 mt-4">
                    <a href="{{ route('login') }}" class="text-sm text-white/80 hover:text-white transition-colors">
                        Sudah punya akun? <span class="font-medium">Masuk</span>
                    </a>
                </div>
            @endguest
        </div>
    </x-slot>

    <!-- Isi Halaman (di luar band) -->
    <div style="background-color: var(--color-bg);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            @guest
                <!-- Strip Angka: Statistik Tamu -->
                <div data-reveal class="mb-12" data-strip-stats>
                    @php
                        $metrik = [
                            ['label' => 'Pelatihan dibuka', 'nilai' => $stats['pelatihan_dibuka']],
                            ['label' => 'Total pelatihan', 'nilai' => $stats['total_pelatihan_pernah']],
                            ['label' => 'Peserta terverifikasi', 'nilai' => $stats['peserta_terverifikasi']],
                        ];
                        if ($stats['pelatihan_dibuka'] > 0) {
                            $metrik[] = ['label' => 'Sisa kuota dibuka', 'nilai' => $stats['sisa_kuota_total']];
                        }
                    @endphp
                    <div class="grid {{ count($metrik) === 3 ? 'grid-cols-3' : 'grid-cols-2 md:grid-cols-4' }} gap-px" style="background-color: var(--color-line);">
                        @foreach ($metrik as $m)
                            <div class="p-6 text-center" style="background-color: var(--color-surface);">
                                <div class="text-2xl sm:text-3xl font-bold mb-2" style="color: var(--color-primary);" data-count-to="{{ $m['nilai'] }}">
                                    {{ $m['nilai'] }}
                                </div>
                                <p class="text-[11px] sm:text-xs leading-tight" style="color: var(--color-muted);">
                                    {{ $m['label'] }}
                                </p>
                                <div class="min-h-[1rem]">
                                    @if ($m['nilai'] == 0)
                                        <p class="text-[11px] sm:text-xs" style="color: var(--color-muted);">belum ada</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bar Cari -->
                <div data-reveal data-reveal-delay="1" class="mb-12">
                    <form action="{{ route('pelatihan.katalog') }}" method="GET" class="flex gap-2 max-w-md">
                        <input 
                            type="text" 
                            name="q" 
                            placeholder="Cari pelatihan..." 
                            class="flex-1 px-4 py-3 rounded-full border focus:outline-none focus:ring-2" 
                            style="border-color: var(--color-line);"
                        >
                        <button 
                            type="submit" 
                            class="px-6 py-3 rounded-full font-semibold text-sm text-white transition-colors hover:opacity-90"
                            style="background-color: var(--color-primary);"
                        >
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Scroll Hint untuk Tamu -->
                @if (request()->user() === null)
                    <div class="fixed bottom-24 md:bottom-auto md:static md:mt-6 left-1/2 -translate-x-1/2 md:translate-x-0 md:left-0 md:bottom-auto" aria-hidden="true" data-scroll-hint>
                        <div class="animate-bounce text-white/60" style="animation: bounce 2s infinite;">
                            <svg class="w-6 h-6 mx-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </div>
                    </div>
                @endif

                <!-- Pelatihan yang Sedang Dibuka -->
                <div data-reveal data-reveal-delay="2" class="mb-12" data-section="training-open">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold" style="color: var(--color-text);">
                            Pelatihan yang sedang dibuka
                        </h2>
                        @if ($pelatihanDibuka->count() > 0)
                            <a href="{{ route('pelatihan.katalog') }}" class="text-sm font-medium transition-opacity hover:opacity-75" style="color: var(--color-primary);">
                                Lihat semua
                            </a>
                        @endif
                    </div>

                    @if ($pelatihanDibuka->count() > 0)
                        <!-- Chip Filter -->
                        @php
                            $metodes = $pelatihanDibuka->pluck('metode')->unique();
                        @endphp
                        @if ($metodes->count() > 1)
                            <div x-data="{ filter: 'semua' }" class="mb-6 flex flex-wrap gap-2">
                                <button @click="filter = 'semua'" :class="{ 'opacity-100': filter === 'semua', 'opacity-50': filter !== 'semua' }" class="px-4 py-2 rounded-full font-semibold text-sm transition-all duration-200 active:scale-[0.96]" style="background-color: var(--color-primary); color: white;">
                                    Semua
                                </button>
                                @foreach ($metodes as $metode)
                                    <button @click="filter = '{{ $metode->value }}'" :class="{ 'opacity-100': filter === '{{ $metode->value }}', 'opacity-50': filter !== '{{ $metode->value }}' }" class="px-4 py-2 rounded-full font-semibold text-sm transition-all duration-200 active:scale-[0.96]" style="background-color: var(--color-primary); color: white;">
                                        {{ $metode->label() }}
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="mb-6 overflow-x-auto snap-x snap-mandatory md:overflow-x-hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:grid">
                                @foreach ($pelatihanDibuka as $index => $pelatihan)
                                    <div data-reveal data-reveal-delay="{{ $index }}" data-training-card :class="{ 'hidden': filter !== 'semua' && filter !== '{{ $pelatihan->metode->value }}' }" class="flex-shrink-0 md:flex-shrink w-[85%] md:w-full p-6 rounded-lg border relative overflow-hidden transition-all duration-200 @media(hover: hover) hover:translate-y-[-2px] hover:shadow-lg active:scale-[0.98] snap-center" style="background-color: white; border-color: var(--color-line);">
                                        <!-- Stretched Link ke Detail -->
                                        <a href="{{ route('pelatihan.detail', $pelatihan) }}" class="absolute inset-0 z-0" aria-label="Detail {{ $pelatihan->nama }}"></a>

                                        <!-- Content (z-10 agar bisa diklik) -->
                                        <div class="relative z-10">
                                            <!-- Nama Pelatihan + Arrow -->
                                            <div class="flex justify-between items-start mb-2 group">
                                                <h3 class="text-lg font-bold flex-1" style="color: var(--color-text);">
                                                    {{ $pelatihan->nama }}
                                                </h3>
                                                <svg class="w-5 h-5 ml-2 flex-shrink-0 transition-transform duration-200 group-hover:translate-x-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                                    <path d="m9 18 6-6-6-6"></path>
                                                </svg>
                                            </div>

                                            <!-- Tanggal & Lokasi -->
                                            <div class="mb-4 space-y-2 text-sm" style="color: var(--color-muted);">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <circle cx="12" cy="12" r="1"></circle>
                                                        <path d="M12 1v6m6.22-2.22-4.24 4.24m6 6h-6m2.22 6.22-4.24-4.24m-6-6h-6"></path>
                                                    </svg>
                                                    <span class="text-xs">{{ $pelatihan->tanggal_mulai->format('d M Y') }} sampai {{ $pelatihan->tanggal_selesai->format('d M Y') }}</span>
                                                </div>
                                                @php
                                                    $hari_lagi = now()->diffInDays($pelatihan->tanggal_mulai, false);
                                                @endphp
                                                @if ($hari_lagi > 0)
                                                    <div class="flex items-center gap-2" style="color: var(--color-primary);">
                                                        <svg class="w-4 h-4 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M12 2v20m10-10H2"></path>
                                                        </svg>
                                                        <span class="text-xs">Dimulai: dalam {{ $hari_lagi }} hari</span>
                                                    </div>
                                                @endif
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                        <circle cx="12" cy="10" r="3"></circle>
                                                    </svg>
                                                    <span class="text-xs">{{ $pelatihan->lokasi }}</span>
                                                </div>
                                            </div>

                                            <!-- Progress Bar Kuota -->
                                            <div class="mb-4">
                                                @php
                                                    $tersedia = $pelatihan->kuota - $pelatihan->pendaftarans()->where('status_verifikasi', 'diverifikasi')->count();
                                                    $persentase = $pelatihan->kuota > 0 ? round((($pelatihan->kuota - $tersedia) / $pelatihan->kuota) * 100) : 0;
                                                @endphp
                                                <div class="flex justify-between items-center mb-2">
                                                    <span class="text-xs font-medium" style="color: var(--color-text);">Kuota</span>
                                                    <span class="text-xs" style="color: var(--color-muted);">{{ $tersedia }}/{{ $pelatihan->kuota }}</span>
                                                </div>
                                                <div class="w-full h-2 rounded-full" style="background-color: var(--color-line);">
                                                    <div class="h-full rounded-full transition-all duration-700" style="background-color: var(--color-primary); width: {{ $persentase }}%;"></div>
                                                </div>
                                            </div>

                                            <!-- Tombol Detail -->
                                            <a href="{{ route('pelatihan.detail', $pelatihan) }}" data-ripple class="inline-block px-4 py-2 rounded-full font-semibold text-sm text-white transition-all duration-120 active:scale-[0.96] relative z-10" style="background-color: var(--color-primary);">
                                                Lihat detail
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="p-12 text-center rounded-lg" style="background-color: var(--color-surface);">
                            <svg class="w-12 h-12 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-muted);" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                <path d="M16 2v4M8 2v4M3 10h18"></path>
                            </svg>
                            <p class="mb-4" style="color: var(--color-text); font-weight: 500;">
                                Belum ada pelatihan yang dibuka saat ini
                            </p>
                            <a href="{{ route('pelatihan.katalog') }}" class="inline-block px-4 py-2 rounded-full font-semibold text-sm text-white transition-colors hover:opacity-90" style="background-color: var(--color-primary);">
                                Lihat riwayat pelatihan
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Segera Dimulai -->
                <div data-reveal data-reveal-delay="3" class="mb-12" data-section="segera-dimulai">
                    @php
                        $pelatihanSegera = $pelatihanDibuka->filter(function($p) {
                            return now()->diffInDays($p->tanggal_mulai, false) > 0 && now()->diffInDays($p->tanggal_mulai, false) <= 7;
                        });
                    @endphp
                    @if ($pelatihanSegera->count() > 0)
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold" style="color: var(--color-text);">
                                Segera dimulai
                            </h2>
                        </div>
                        <div class="mb-6 overflow-x-auto snap-x snap-mandatory md:overflow-x-hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:grid">
                                @foreach ($pelatihanSegera as $index => $pelatihan)
                                    <div data-reveal data-reveal-delay="{{ $index }}" class="flex-shrink-0 md:flex-shrink w-[85%] md:w-full p-6 rounded-lg border relative overflow-hidden transition-all duration-200 hover:translate-y-[-2px] hover:shadow-lg active:scale-[0.98] snap-center" style="background-color: white; border-color: var(--color-line);">
                                        <!-- Stretched Link ke Detail -->
                                        <a href="{{ route('pelatihan.detail', $pelatihan) }}" class="stretched-link absolute inset-0 z-0" aria-label="Detail {{ $pelatihan->nama }}"></a>
                                        <!-- Content (z-10 agar bisa diklik) -->
                                        <div class="relative z-10">
                                            <!-- Nama Pelatihan -->
                                            <h3 class="text-lg font-bold mb-2" style="color: var(--color-text);">
                                                {{ $pelatihan->nama }}
                                            </h3>
                                            <!-- Dimulai dalam N hari -->
                                            <div class="mb-4 text-sm font-medium" style="color: var(--color-primary);">
                                                Dimulai: dalam {{ now()->diffInDays($pelatihan->tanggal_mulai, false) }} hari
                                            </div>
                                            <!-- Tanggal -->
                                            <div class="mb-4 text-sm" style="color: var(--color-muted);">
                                                <span>{{ $pelatihan->tanggal_mulai->format('d M Y') }} sampai {{ $pelatihan->tanggal_selesai->format('d M Y') }}</span>
                                            </div>
                                            <!-- Kuota -->
                                            <div class="mb-4">
                                                @php
                                                    $tersedia = $pelatihan->kuota - $pelatihan->pendaftarans()->where('status_verifikasi', 'diverifikasi')->count();
                                                    $persentase = $pelatihan->kuota > 0 ? round((($pelatihan->kuota - $tersedia) / $pelatihan->kuota) * 100) : 0;
                                                @endphp
                                                <div class="flex justify-between items-center mb-2">
                                                    <span class="text-xs font-medium" style="color: var(--color-text);">Kuota</span>
                                                    <span class="text-xs" style="color: var(--color-muted);">{{ $tersedia }}/{{ $pelatihan->kuota }}</span>
                                                </div>
                                                <div class="w-full h-2 rounded-full" style="background-color: var(--color-line);">
                                                    <div class="h-full rounded-full transition-all duration-700" style="background-color: var(--color-primary); width: {{ $persentase }}%;"></div>
                                                </div>
                                            </div>
                                            <!-- Tombol -->
                                            <a href="{{ route('pelatihan.detail', $pelatihan) }}" data-ripple class="inline-block px-4 py-2 rounded-full font-semibold text-sm text-white transition-all duration-120 active:scale-[0.96] relative z-10" style="background-color: var(--color-primary);">
                                                Lihat detail
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Yang Kamu Dapat -->
                <div data-reveal data-reveal-delay="4" class="mb-12">
                    <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                        Yang kamu dapat di portal ini
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Daftar Online -->
                        <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: var(--color-primary-soft);">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold mb-2" style="color: var(--color-text);">Daftar online</h3>
                                    <p class="text-sm" style="color: var(--color-muted);">Daftar pelatihan kapan saja tanpa harus datang langsung.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Kartu Peserta Digital -->
                        <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: var(--color-primary-soft);">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                        <path d="M16 11h.01"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold mb-2" style="color: var(--color-text);">Kartu peserta digital</h3>
                                    <p class="text-sm" style="color: var(--color-muted);">Cetak kartu peserta atau simpan di ponsel.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Sertifikat -->
                        <div class="p-6 rounded-lg border" style="background-color: white; border-color: var(--color-line);">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: var(--color-primary-soft);">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);" aria-hidden="true">
                                        <path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 4.5a10 10 0 0 1-18.8 4.2"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold mb-2" style="color: var(--color-text);">Sertifikat</h3>
                                    <p class="text-sm" style="color: var(--color-muted);">Unduh sertifikat setelah lulus pelatihan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cara Mendaftar -->
                <div data-reveal data-reveal-delay="5" class="mb-12">
                    <h2 class="text-2xl font-bold mb-8" style="color: var(--color-text);">
                        Cara mendaftar
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
                        <!-- Step 1 -->
                        <div class="relative" data-reveal-step="1">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white mb-4 transition-all duration-300" style="background-color: var(--color-primary); --step-color: var(--color-primary);" data-step-indicator>
                                    1
                                </div>
                                <h3 class="font-bold text-center mb-2" style="color: var(--color-text);">Buat akun</h3>
                                <p class="text-sm text-center" style="color: var(--color-muted);">Daftar dengan email atau nomor telepon.</p>
                            </div>
                        </div>

                        <!-- Connector Line -->
                        <div class="hidden md:flex items-center justify-center" data-reveal-step="1-2">
                            <div class="w-full h-1 rounded-full transition-all duration-300" style="background: linear-gradient(90deg, var(--color-line) 0%, var(--color-primary) 100%); --step-fill: 0%;"></div>
                        </div>

                        <!-- Step 2 -->
                        <div class="relative" data-reveal-step="2">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white mb-4 transition-all duration-300" style="background-color: var(--color-primary); --step-color: var(--color-line);" data-step-indicator>
                                    2
                                </div>
                                <h3 class="font-bold text-center mb-2" style="color: var(--color-text);">Pilih pelatihan</h3>
                                <p class="text-sm text-center" style="color: var(--color-muted);">Lihat jadwal dan daftar pelatihan pilihan.</p>
                            </div>
                        </div>

                        <!-- Connector Line -->
                        <div class="hidden md:flex items-center justify-center" data-reveal-step="2-3">
                            <div class="w-full h-1 rounded-full transition-all duration-300" style="background: linear-gradient(90deg, var(--color-line) 0%, var(--color-line) 100%);"></div>
                        </div>

                        <!-- Step 3 -->
                        <div class="relative" data-reveal-step="3">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white mb-4 transition-all duration-300" style="background-color: var(--color-primary); --step-color: var(--color-line);" data-step-indicator>
                                    3
                                </div>
                                <h3 class="font-bold text-center mb-2" style="color: var(--color-text);">Verifikasi</h3>
                                <p class="text-sm text-center" style="color: var(--color-muted);">Tim kami verifikasi data Anda.</p>
                            </div>
                        </div>

                        <!-- Connector Line -->
                        <div class="hidden md:flex items-center justify-center" data-reveal-step="3-4">
                            <div class="w-full h-1 rounded-full transition-all duration-300" style="background: linear-gradient(90deg, var(--color-line) 0%, var(--color-line) 100%);"></div>
                        </div>

                        <!-- Step 4 -->
                        <div class="relative" data-reveal-step="4">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white mb-4 transition-all duration-300" style="background-color: var(--color-primary); --step-color: var(--color-line);" data-step-indicator>
                                    4
                                </div>
                                <h3 class="font-bold text-center mb-2" style="color: var(--color-text);">Ikuti</h3>
                                <p class="text-sm text-center" style="color: var(--color-muted);">Ikuti pelatihan dan dapatkan sertifikat.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lokasi dan Kontak -->
                <div data-reveal data-reveal-delay="6" class="mb-12">
                    <h2 class="text-2xl font-bold mb-8" style="color: var(--color-text);">
                        Lokasi dan kontak
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Foto -->
                        <div data-reveal>
                            <img src="{{ asset('images/gedung-saraswati.jpeg') }}" alt="Gedung Saraswati Bapelkes DIY" class="w-full h-64 object-cover rounded-xl" loading="lazy">
                        </div>

                        <!-- Kontak -->
                        <div data-reveal class="flex flex-col justify-center space-y-6">
                            <div>
                                <h3 class="font-bold mb-2" style="color: var(--color-text);">Alamat</h3>
                                <p class="text-sm" style="color: var(--color-muted);">Jl. Raya Solo km 12,8, Tirtomartani, Kalasan, Sleman, Daerah Istimewa Yogyakarta</p>
                            </div>
                            <div>
                                <h3 class="font-bold mb-2" style="color: var(--color-text);">Email</h3>
                                <a href="mailto:bapelkes@jogjaprov.go.id" class="text-sm font-medium transition-colors hover:opacity-75" style="color: var(--color-primary);">
                                    bapelkes@jogjaprov.go.id
                                </a>
                            </div>
                            <div>
                                <h3 class="font-bold mb-2" style="color: var(--color-text);">Telepon</h3>
                                <a href="tel:+627****7253" class="text-sm font-medium transition-colors hover:opacity-75" style="color: var(--color-primary);" data-copy="+627****7253">
                                    +627****7253
                                </a>
                            </div>
                            <a href="https://www.google.com/maps/search/Jl.+Raya+Solo+km+12,8+Tirtomartani+Kalasan+Sleman" target="_blank" rel="noopener noreferrer" class="inline-block px-6 py-3 rounded-full font-semibold text-sm text-white transition-all duration-120 active:scale-[0.96]" style="background-color: var(--color-primary); width: fit-content;">
                                Buka di peta
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Ajakan Akhir -->
                <div data-reveal data-reveal-delay="7" class="mb-12 p-8 md:p-12 rounded-lg" style="background: linear-gradient(135deg, var(--color-primary) 0%, rgba(var(--color-primary-rgb), 0.8) 100%);">
                    <div class="max-w-3xl mx-auto text-center">
                        <h2 class="text-2xl md:text-3xl font-bold mb-4 text-white">
                            Siap untuk mengembangkan skill kesehatan Anda?
                        </h2>
                        <p class="text-white/90 mb-8 text-base md:text-lg">
                            Jadilah bagian dari ribuan peserta yang telah menempuh pelatihan di Bapelkes DIY dan dapatkan sertifikat yang diakui industri.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('pelatihan.katalog') }}" data-ripple class="inline-block px-6 py-3 rounded-full font-semibold text-sm text-white transition-all duration-120 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-white" style="background-color: white; color: var(--color-primary);">
                                Lihat semua pelatihan
                            </a>
                            <a href="{{ route('register') }}" class="inline-block px-6 py-3 rounded-full font-semibold text-sm border border-white text-white transition-all duration-120 hover:bg-white/10 active:scale-[0.96] focus:ring-2 focus:ring-offset-2 focus:ring-white">
                                Daftar akun baru
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Floating Register Button untuk Mobile Tamu -->
                <div class="fixed bottom-4 left-4 right-4 md:hidden z-40" data-floating-register style="display: none;">
                    <a href="{{ route('register') }}" data-ripple class="block w-full px-6 py-3 rounded-full font-semibold text-sm text-white transition-all duration-120 active:scale-[0.96] text-center" style="background-color: var(--color-primary);">
                        Daftar Akun
                    </a>
                </div>
            @endguest

            @auth
                <!-- Konten untuk Peserta/Staf -->
                <div data-reveal class="mb-12">
                    <h2 class="text-2xl font-bold mb-6" style="color: var(--color-text);">
                        @if (auth()->user()->isStaf())
                            Dashboard Panitia
                        @else
                            Pelatihan saya
                        @endif
                    </h2>
                    <div class="p-12 text-center rounded-lg" style="background-color: var(--color-surface);">
                        @if (auth()->user()->isStaf())
                            <p style="color: var(--color-muted);">Kelola pelatihan dan verifikasi peserta dari menu Kelola Pelatihan.</p>
                        @else
                            <p style="color: var(--color-muted);">Lihat riwayat pendaftaran Anda di menu Pendaftaran Saya.</p>
                        @endif
                    </div>
                </div>
            @endauth

            <!-- Back to Top Button -->
            <button aria-label="Kembali ke atas" data-back-to-top class="fixed bottom-4 right-4 p-3 rounded-full text-white opacity-0 pointer-events-none transition-all duration-200 focus:ring-2 focus:ring-offset-2" style="background-color: var(--color-primary);" data-reveal>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 19V5m-7 7 7-7 7 7"></path>
                </svg>
            </button>
        </div>
    </div>
</x-app-layout>
