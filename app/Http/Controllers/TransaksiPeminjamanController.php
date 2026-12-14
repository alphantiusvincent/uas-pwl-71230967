<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');
        $keyword = $request->query('keyword');

        $data = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when($user->peran === 'anggota', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->whereHas('peralatan', function ($p) use ($keyword) {
                        $p->where('nama_alat', 'like', '%' . $keyword . '%')
                            ->orWhere('kode_alat', 'like', '%' . $keyword . '%');
                    })->orWhereHas('user', function ($u) use ($keyword) {
                        $u->where('name', 'like', '%' . $keyword . '%');
                    });
                });
            })
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id')
            ->get();

        return view('peminjaman.index', compact('data', 'statusFilter', 'keyword'));
    }

    public function create(Request $request)
    {
        $anggotaList = User::where('peran', 'anggota')->orderBy('name')->get();
        $peralatanList = Peralatan::orderBy('kode_alat')->get();
        $selectedPeralatanId = $request->query('peralatan_id');

        return view('peminjaman.create', compact('anggotaList', 'peralatanList', 'selectedPeralatanId'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'peralatan_id' => ['required', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
        ];

        if ($user->peran === 'admin') {
            $rules['user_id'] = ['required', 'exists:users,id'];
        }

        $validated = $request->validate($rules);
        $peminjamId = $user->peran === 'admin' ? (int) $validated['user_id'] : $user->id;

        DB::transaction(function () use ($validated, $peminjamId) {
            $peralatan = Peralatan::where('id', $validated['peralatan_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($peralatan->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$peralatan->nama_alat} tidak mencukupi (stok tersedia: {$peralatan->stok}).",
                ]);
            }

            $peralatan->decrement('stok', $validated['jumlah']);

            TransaksiPeminjaman::create([
                'user_id' => $peminjamId,
                'peralatan_id' => $peralatan->id,
                'jumlah' => $validated['jumlah'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan dan stok peralatan otomatis berkurang.');
    }

    public function edit(TransaksiPeminjaman $peminjaman)
    {
        $user = auth()->user();

        if ($user->peran === 'anggota' && $peminjaman->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah transaksi peminjaman ini.');
        }

        $anggotaList = User::where('peran', 'anggota')->orderBy('name')->get();
        $peralatanList = Peralatan::orderBy('kode_alat')->get();

        return view('peminjaman.edit', compact('peminjaman', 'anggotaList', 'peralatanList'));
    }

    public function update(Request $request, TransaksiPeminjaman $peminjaman)
    {
        $user = auth()->user();

        if ($user->peran === 'anggota' && $peminjaman->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah transaksi peminjaman ini.');
        }

        if ($user->peran === 'admin') {
            $validated = $request->validate([
                'user_id' => ['required', 'exists:users,id'],
                'peralatan_id' => ['required', 'exists:peralatan,id'],
                'jumlah' => ['required', 'integer', 'min:1'],
                'tanggal_pinjam' => ['required', 'date'],
                'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
                'status' => ['required', 'in:dipinjam,dikembalikan'],
            ]);

            $newUserId = (int) $validated['user_id'];
            $newPeralatanId = (int) $validated['peralatan_id'];
            $newJumlah = (int) $validated['jumlah'];
            $newTanggalPinjam = $validated['tanggal_pinjam'];
            $newTanggalKembali = $validated['tanggal_kembali'] ?? null;
            $newStatus = $validated['status'];
        } else {
            $validated = $request->validate([
                'status' => ['required', 'in:dipinjam,dikembalikan'],
                'tanggal_kembali' => ['nullable', 'date'],
            ]);

            $newUserId = $peminjaman->user_id;
            $newPeralatanId = $peminjaman->peralatan_id;
            $newJumlah = $peminjaman->jumlah;
            $newTanggalPinjam = $peminjaman->tanggal_pinjam->format('Y-m-d');
            $newTanggalKembali = $validated['tanggal_kembali'] ?? null;
            $newStatus = $validated['status'];
        }

        DB::transaction(function () use (
            $peminjaman,
            $newUserId,
            $newPeralatanId,
            $newJumlah,
            $newTanggalPinjam,
            $newTanggalKembali,
            $newStatus
        ) {
           
            if ($peminjaman->status === 'dipinjam') {
                $peralatanLama = Peralatan::where('id', $peminjaman->peralatan_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $peralatanLama->increment('stok', $peminjaman->jumlah);
            }

           
            if ($newStatus === 'dipinjam') {
                $peralatanBaru = Peralatan::where('id', $newPeralatanId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($peralatanBaru->stok < $newJumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok {$peralatanBaru->nama_alat} tidak mencukupi (stok tersedia: {$peralatanBaru->stok}).",
                    ]);
                }

                $peralatanBaru->decrement('stok', $newJumlah);
                $tanggalKembaliFinal = null;
            } else {
                $tanggalKembaliFinal = $newTanggalKembali ?: ($peminjaman->tanggal_kembali?->format('Y-m-d') ?? now()->toDateString());
            }

            $peminjaman->update([
                'user_id' => $newUserId,
                'peralatan_id' => $newPeralatanId,
                'jumlah' => $newJumlah,
                'tanggal_pinjam' => $newTanggalPinjam,
                'tanggal_kembali' => $tanggalKembaliFinal,
                'status' => $newStatus,
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data transaksi peminjaman dan stok peralatan berhasil diperbarui.');
    }

    public function kembalikan(TransaksiPeminjaman $peminjaman)
    {
        $user = auth()->user();

        if ($user->peran === 'anggota' && $peminjaman->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengembalikan transaksi peminjaman ini.');
        }

        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Peralatan pada transaksi ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peralatan = Peralatan::where('id', $peminjaman->peralatan_id)
                ->lockForUpdate()
                ->firstOrFail();

            $peralatan->increment('stok', $peminjaman->jumlah);

            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peralatan berhasil dikembalikan dan stok peralatan telah bertambah kembali.');
    }

    public function destroy(TransaksiPeminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status === 'dipinjam') {
                $peralatan = Peralatan::where('id', $peminjaman->peralatan_id)
                    ->lockForUpdate()
                    ->first();

                if ($peralatan) {
                    $peralatan->increment('stok', $peminjaman->jumlah);
                }
            }

            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus dan stok peralatan telah disesuaikan.');
    }

    public function pdf(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $peminjaman = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when($user->peran === 'anggota', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('peminjaman.pdf', compact('peminjaman', 'user', 'statusFilter'))
            ->setPaper('a4', 'landscape');

        if ($request->boolean('download')) {
            return $pdf->download('Laporan_Peminjaman_Lab_' . now()->format('Ymd_His') . '.pdf');
        }

        return $pdf->stream('Laporan_Peminjaman_Lab.pdf');
    }
}
