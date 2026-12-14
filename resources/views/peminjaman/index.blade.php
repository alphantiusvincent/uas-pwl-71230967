<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->peran === 'admin' ? 'Manajemen Seluruh Transaksi Peminjaman' : 'Daftar Peminjaman Peralatan Saya' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('peminjaman.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                            + Pinjam Peralatan
                        </a>

                        <a href="{{ route('peminjaman.pdf', ['status' => $statusFilter]) }}" target="_blank"
                           class="px-4 py-2 bg-emerald-600 text-white text-sm rounded hover:bg-emerald-700">
                            Cetak Laporan PDF
                        </a>
                    </div>

                    <form method="GET" action="{{ route('peminjaman.index') }}" class="flex flex-wrap items-center gap-2">
                        <input type="text" name="keyword" value="{{ $keyword ?? '' }}"
                               placeholder="Cari alat / peminjam..."
                               class="border-gray-300 rounded-md shadow-sm text-sm">

                        <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="dipinjam" {{ ($statusFilter ?? '') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="dikembalikan" {{ ($statusFilter ?? '') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>

                        <button type="submit" class="px-3 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800">
                            Filter
                        </button>
                        @if(!empty($statusFilter) || !empty($keyword))
                            <a href="{{ route('peminjaman.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-3 py-2">No.</th>
                                <th class="border px-3 py-2 text-left">Peminjam</th>
                                <th class="border px-3 py-2 text-left">Peralatan</th>
                                <th class="border px-3 py-2 text-center">Jumlah</th>
                                <th class="border px-3 py-2 text-center">Tgl Pinjam</th>
                                <th class="border px-3 py-2 text-center">Tgl Kembali</th>
                                <th class="border px-3 py-2 text-center">Status</th>
                                <th class="border px-3 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="border px-3 py-2 text-center">{{ $loop->iteration }}</td>
                                    <td class="border px-3 py-2">
                                        <div class="font-medium text-gray-800">{{ $item->user->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->user->email ?? '' }}</div>
                                    </td>
                                    <td class="border px-3 py-2">
                                        <span class="font-mono font-semibold text-indigo-700">{{ $item->peralatan->kode_alat ?? '-' }}</span>
                                        — {{ $item->peralatan->nama_alat ?? '-' }}
                                    </td>
                                    <td class="border px-3 py-2 text-center font-semibold">{{ $item->jumlah }} Unit</td>
                                    <td class="border px-3 py-2 text-center">{{ $item->tanggal_pinjam?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="border px-3 py-2 text-center">{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('Y-m-d') : '-' }}</td>
                                    <td class="border px-3 py-2 text-center">
                                        @if($item->status === 'dipinjam')
                                            <span class="px-2 py-1 text-xs font-semibold rounded bg-amber-100 text-amber-800">DIPINJAM</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800">DIKEMBALIKAN</span>
                                        @endif
                                    </td>
                                    <td class="border px-3 py-2 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            @if($item->status === 'dipinjam')
                                                <form action="{{ route('peminjaman.kembalikan', $item->id) }}" method="POST"
                                                      onsubmit="return confirm('Konfirmasi pengembalian peralatan ini? Stok akan otomatis dikembalikan.');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white text-xs rounded hover:bg-emerald-700">
                                                        Kembalikan
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('peminjaman.edit', $item->id) }}"
                                               class="px-2.5 py-1 bg-amber-500 text-white text-xs rounded hover:bg-amber-600">
                                                Edit
                                            </a>

                                            @if(auth()->user()->peran === 'admin')
                                                <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus data transaksi ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="border px-3 py-4 text-center text-gray-500">Belum ada data transaksi peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
