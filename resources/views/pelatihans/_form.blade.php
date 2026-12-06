<form action="{{ $action }}" method="POST" class="space-y-6" @submit="$nextTick(() => { if (! $event.defaultPrevented) submitting = true })" x-data="{ submitting: false }">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <label for="nama" class="block text-sm font-medium text-[var(--color-text)]">Nama Pelatihan <span class="text-[var(--color-danger)]">*</span></label>
        <input type="text" name="nama" id="nama" value="{{ old('nama', $pelatihan?->nama) }}" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('nama') border-[var(--color-danger)] @enderror" required>
        @error('nama')
            <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="deskripsi" class="block text-sm font-medium text-[var(--color-text)]">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="4" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('deskripsi') border-[var(--color-danger)] @enderror">{{ old('deskripsi', $pelatihan?->deskripsi) }}</textarea>
        @error('deskripsi')
            <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="persyaratan" class="block text-sm font-medium text-[var(--color-text)]">Persyaratan</label>
        <textarea name="persyaratan" id="persyaratan" rows="4" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('persyaratan') border-[var(--color-danger)] @enderror">{{ old('persyaratan', $pelatihan?->persyaratan) }}</textarea>
        @error('persyaratan')
            <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <label for="tanggal_mulai" class="block text-sm font-medium text-[var(--color-text)]">Tanggal Mulai <span class="text-[var(--color-danger)]">*</span></label>
            <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $pelatihan?->tanggal_mulai?->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('tanggal_mulai') border-[var(--color-danger)] @enderror" required>
            @error('tanggal_mulai')
                <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tanggal_selesai" class="block text-sm font-medium text-[var(--color-text)]">Tanggal Selesai <span class="text-[var(--color-danger)]">*</span></label>
            <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $pelatihan?->tanggal_selesai?->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('tanggal_selesai') border-[var(--color-danger)] @enderror" required>
            @error('tanggal_selesai')
                <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <label for="lokasi" class="block text-sm font-medium text-[var(--color-text)]">Lokasi <span class="text-[var(--color-danger)]">*</span></label>
            <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $pelatihan?->lokasi) }}" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('lokasi') border-[var(--color-danger)] @enderror" required>
            @error('lokasi')
                <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="kuota" class="block text-sm font-medium text-[var(--color-text)]">Kuota <span class="text-[var(--color-danger)]">*</span></label>
            <input type="number" name="kuota" id="kuota" min="1" value="{{ old('kuota', $pelatihan?->kuota) }}" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('kuota') border-[var(--color-danger)] @enderror" required>
            @error('kuota')
                <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="metode" class="block text-sm font-medium text-[var(--color-text)]">Metode <span class="text-[var(--color-danger)]">*</span></label>
        <select name="metode" id="metode" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('metode') border-[var(--color-danger)] @enderror" required>
            @foreach (\App\Enums\MetodePelatihan::cases() as $metodeOption)
                <option value="{{ $metodeOption->value }}" {{ old('metode', $pelatihan?->metode?->value) === $metodeOption->value ? 'selected' : '' }}>{{ $metodeOption->label() }}</option>
            @endforeach
        </select>
        @error('metode')
            <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-[var(--color-text)]">Status <span class="text-[var(--color-danger)]">*</span></label>
        <select name="status" id="status" class="mt-1 block w-full rounded-md border-[var(--color-line)] shadow-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] sm:text-sm border px-3 py-2 @error('status') border-[var(--color-danger)] @enderror" required>
            <option value="{{ \App\Enums\StatusPelatihan::Draft->value }}" {{ old('status', $pelatihan?->status?->value) === \App\Enums\StatusPelatihan::Draft->value ? 'selected' : '' }}>Draft</option>
            <option value="{{ \App\Enums\StatusPelatihan::Dibuka->value }}" {{ old('status', $pelatihan?->status?->value) === \App\Enums\StatusPelatihan::Dibuka->value ? 'selected' : '' }}>Dibuka</option>
            <option value="{{ \App\Enums\StatusPelatihan::Ditutup->value }}" {{ old('status', $pelatihan?->status?->value) === \App\Enums\StatusPelatihan::Ditutup->value ? 'selected' : '' }}>Ditutup</option>
            <option value="{{ \App\Enums\StatusPelatihan::Selesai->value }}" {{ old('status', $pelatihan?->status?->value) === \App\Enums\StatusPelatihan::Selesai->value ? 'selected' : '' }}>Selesai</option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-[var(--color-danger)]">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end space-x-3">
        <a href="{{ route('pelatihans.index') }}" class="inline-flex items-center px-4 py-2 border border-[var(--color-line)] shadow-sm text-sm font-medium rounded-md text-[var(--color-text)] bg-white hover:bg-[var(--color-bg)] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-primary)]">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50 disabled:cursor-not-allowed" style="background-color: var(--color-primary);" x-bind:disabled="submitting">
            <span x-show="!submitting">{{ $submitLabel }}</span>
            <span x-show="submitting" class="inline-flex items-center gap-2">
                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            </span>
        </button>
    </div>
</form>
