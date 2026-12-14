<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Sistem Peminjaman Peralatan Laboratorium
            </h2>
            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">
                Selamat Datang, {{ auth()->user()->name }} ({{ strtoupper(auth()->user()->peran) }})
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-indigo-600">
                    <p class="text-xs font-medium text-gray-500 uppercase">Jenis Peralatan</p>
                    <p class="mt-1 text-2xl font-bold text-gray-800">{{ $totalPeralatan }}</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-blue-600">
                    <p class="text-xs font-medium text-gray-500 uppercase">Total Stok Tersedia</p>
                    <p class="mt-1 text-2xl font-bold text-gray-800">{{ $totalStok }} Unit</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-amber-500">
                    <p class="text-xs font-medium text-gray-500 uppercase">Sedang Dipinjam</p>
                    <p class="mt-1 text-2xl font-bold text-amber-600">{{ $sedangDipinjam }} Transaksi</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-emerald-600">
                    <p class="text-xs font-medium text-gray-500 uppercase">Sudah Dikembalikan</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $sudahDikembalikan }} Transaksi</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-purple-600">
                    <p class="text-xs font-medium text-gray-500 uppercase">Anggota Terdaftar</p>
                    <p class="mt-1 text-2xl font-bold text-gray-800">{{ $totalAnggota }} Orang</p>
                </div>
            </div>

            <!-- Aksi Cepat -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <h3 class="text-base font-semibold text-gray-800">Transaksi Peminjaman Terbaru</h3>
                    <div class="flex flex-wrap gap-2">
                        @if(auth()->user()->peran === 'admin')
                            <a href="{{ route('peralatan.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                + Tambah Peralatan
                            </a>
                        @endif
                        <a href="{{ route('peminjaman.create') }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                            + Catat Peminjaman
                        </a>
                        <a href="{{ route('peminjaman.pdf') }}" target="_blank" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded hover:bg-emerald-700">
                            Cetak Laporan PDF
                        </a>
                    </div>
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
                                <th class="border px-3 py-2 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanTerbaru as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="border px-3 py-2 text-center">{{ $loop->iteration }}</td>
                                    <td class="border px-3 py-2">{{ $item->user->name ?? '-' }}</td>
                                    <td class="border px-3 py-2">
                                        <span class="font-semibold text-gray-700">{{ $item->peralatan->kode_alat ?? '-' }}</span>
                                        — {{ $item->peralatan->nama_alat ?? '-' }}
                                    </td>
                                    <td class="border px-3 py-2 text-center">{{ $item->jumlah }}</td>
                                    <td class="border px-3 py-2 text-center">{{ $item->tanggal_pinjam?->format('Y-m-d') }}</td>
                                    <td class="border px-3 py-2 text-center">
                                        @if($item->status === 'dipinjam')
                                            <span class="px-2 py-1 text-xs font-semibold rounded bg-amber-100 text-amber-800">DIPINJAM</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800">DIKEMBALIKAN</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border px-3 py-4 text-center text-gray-500">Belum ada data transaksi peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
