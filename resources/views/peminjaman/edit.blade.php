<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->peran === 'admin' ? 'Edit Transaksi Peminjaman' : 'Perbarui Status Pengembalian Pinjaman' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @if(auth()->user()->peran === 'admin')
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Peminjam (Anggota)</label>
                            <select name="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                @foreach($anggotaList as $anggota)
                                    <option value="{{ $anggota->id }}" {{ old('user_id', $peminjaman->user_id) == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->name }} ({{ $anggota->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Peralatan Laboratorium</label>
                            <select name="peralatan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                @foreach($peralatanList as $alat)
                                    <option value="{{ $alat->id }}" {{ old('peralatan_id', $peminjaman->peralatan_id) == $alat->id ? 'selected' : '' }}>
                                        [{{ $alat->kode_alat }}] {{ $alat->nama_alat }} — Stok Saat Ini: {{ $alat->stok }}
                                    </option>
                                @endforeach
                            </select>
                            @error('peralatan_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jumlah Pinjam</label>
                                <input type="number" name="jumlah" min="1" value="{{ old('jumlah', $peminjaman->jumlah) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                @error('jumlah') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam?->format('Y-m-d')) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                @error('tanggal_pinjam') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali?->format('Y-m-d')) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @error('tanggal_kembali') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @else
                        <div class="p-4 rounded-lg bg-gray-50 border border-gray-200 space-y-1 text-sm">
                            <p><span class="font-semibold text-gray-700">Peminjam:</span> {{ $peminjaman->user->name ?? '-' }}</p>
                            <p><span class="font-semibold text-gray-700">Peralatan:</span> [{{ $peminjaman->peralatan->kode_alat ?? '-' }}] {{ $peminjaman->peralatan->nama_alat ?? '-' }}</p>
                            <p><span class="font-semibold text-gray-700">Jumlah Pinjam:</span> {{ $peminjaman->jumlah }} Unit</p>
                            <p><span class="font-semibold text-gray-700">Tanggal Pinjam:</span> {{ $peminjaman->tanggal_pinjam?->format('Y-m-d') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Kembali (Opsional — otomatis terisi hari ini saat dikembalikan)</label>
                            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali?->format('Y-m-d')) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('tanggal_kembali') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status Peminjaman</label>
                        <select name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="dipinjam" {{ old('status', $peminjaman->status) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="dikembalikan" {{ old('status', $peminjaman->status) === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                        @error('status') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t">
                        <a href="{{ route('peminjaman.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300">
                            Batal
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
