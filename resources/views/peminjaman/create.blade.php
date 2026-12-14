<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Form Transaksi Peminjaman Peralatan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
                    @csrf

                    @if(auth()->user()->peran === 'admin')
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Peminjam (Anggota)</label>
                            <select name="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Anggota Peminjam --</option>
                                @foreach($anggotaList as $anggota)
                                    <option value="{{ $anggota->id }}" {{ old('user_id') == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->name }} ({{ $anggota->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Peminjam</label>
                            <input type="text" value="{{ auth()->user()->name }} ({{ auth()->user()->email }})"
                                   class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm text-gray-600" disabled>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Peralatan Laboratorium</label>
                        <select name="peralatan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Peralatan --</option>
                            @foreach($peralatanList as $alat)
                                <option value="{{ $alat->id }}"
                                    {{ old('peralatan_id', $selectedPeralatanId) == $alat->id ? 'selected' : '' }}
                                    {{ $alat->stok <= 0 ? 'disabled' : '' }}>
                                    [{{ $alat->kode_alat }}] {{ $alat->nama_alat }} — Stok Tersedia: {{ $alat->stok }} ({{ $alat->kondisi === 'baik' ? 'Baik' : 'Rusak Ringan' }})
                                </option>
                            @endforeach
                        </select>
                        @error('peralatan_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah Pinjam (Unit)</label>
                            <input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('jumlah') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('tanggal_pinjam') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="p-3 rounded bg-blue-50 border border-blue-200 text-xs text-blue-800">
                        Catatan Integritas Stok: Saat peminjaman disimpan, stok peralatan pada tabel <strong>peralatan</strong> akan berkurang secara otomatis sesuai jumlah unit yang dipinjam.
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t">
                        <a href="{{ route('peminjaman.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300">
                            Batal
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                            Simpan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
