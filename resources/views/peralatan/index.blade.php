<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->peran === 'admin' ? 'Kelola Master Peralatan Laboratorium' : 'Katalog Peralatan Laboratorium' }}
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
                    <div class="flex items-center gap-2">
                        @if(auth()->user()->peran === 'admin')
                            <a href="{{ route('peralatan.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                + Tambah Peralatan
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-xs font-semibold rounded bg-gray-200 text-gray-700">
                                Mode Lihat Katalog [{{ strtoupper(auth()->user()->peran) }}]
                            </span>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('peralatan.index') }}" class="flex flex-wrap items-center gap-2">
                        <input type="text" name="keyword" value="{{ $keyword ?? '' }}"
                               placeholder="Cari kode / nama / kategori..."
                               class="border-gray-300 rounded-md shadow-sm text-sm">

                        <select name="kondisi" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">-- Semua Kondisi --</option>
                            <option value="baik" {{ ($kondisiFilter ?? '') === 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="rusak_ringan" {{ ($kondisiFilter ?? '') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        </select>

                        <button type="submit" class="px-3 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800">
                            Cari & Filter
                        </button>
                        @if(!empty($keyword) || !empty($kondisiFilter))
                            <a href="{{ route('peralatan.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300">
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
                                <th class="border px-3 py-2 text-left">Kode Alat</th>
                                <th class="border px-3 py-2 text-left">Nama Alat</th>
                                <th class="border px-3 py-2 text-left">Kategori</th>
                                <th class="border px-3 py-2 text-center">Stok Tersedia</th>
                                <th class="border px-3 py-2 text-center">Kondisi</th>
                                <th class="border px-3 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $alat)
                                <tr class="hover:bg-gray-50">
                                    <td class="border px-3 py-2 text-center">{{ $loop->iteration }}</td>
                                    <td class="border px-3 py-2 font-mono font-semibold text-indigo-700">{{ $alat->kode_alat }}</td>
                                    <td class="border px-3 py-2 font-medium text-gray-800">{{ $alat->nama_alat }}</td>
                                    <td class="border px-3 py-2">{{ $alat->kategori }}</td>
                                    <td class="border px-3 py-2 text-center">
                                        @if($alat->stok > 0)
                                            <span class="px-2.5 py-0.5 text-xs font-bold rounded bg-blue-100 text-blue-800">{{ $alat->stok }} Unit</span>
                                        @else
                                            <span class="px-2.5 py-0.5 text-xs font-bold rounded bg-red-100 text-red-800">Habis (0)</span>
                                        @endif
                                    </td>
                                    <td class="border px-3 py-2 text-center">
                                        @if($alat->kondisi === 'baik')
                                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-emerald-100 text-emerald-800">Baik</span>
                                        @else
                                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-amber-100 text-amber-800">Rusak Ringan</span>
                                        @endif
                                    </td>
                                    <td class="border px-3 py-2 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            @if($alat->stok > 0)
                                                <a href="{{ route('peminjaman.create', ['peralatan_id' => $alat->id]) }}"
                                                   class="px-2.5 py-1 bg-emerald-600 text-white text-xs rounded hover:bg-emerald-700">
                                                    Pinjam
                                                </a>
                                            @endif

                                            @if(auth()->user()->peran === 'admin')
                                                <a href="{{ route('peralatan.edit', $alat->id) }}"
                                                   class="px-2.5 py-1 bg-amber-500 text-white text-xs rounded hover:bg-amber-600">
                                                    Edit
                                                </a>

                                                <form action="{{ route('peralatan.destroy', $alat->id) }}" method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus peralatan ini?');">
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
                                    <td colspan="7" class="border px-3 py-4 text-center text-gray-500">Data peralatan tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
