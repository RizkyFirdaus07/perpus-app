<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    /**
     * Menampilkan daftar peminjaman beserta data anggota dan buku.
     */
    public function index()
    {
        $loans = Loan::with(['member', 'book'])
            ->orderByDesc('id')
            ->paginate(10);

        return inertia('Loans/Index', [
            'loans' => $loans,
        ]);
    }

    /**
     * Menampilkan form peminjaman.
     */
    public function create()
    {
        $members = Member::orderBy('nama')
            ->get(['id', 'nama', 'nis_nim']);

        // Dropdown hanya menampilkan buku dengan stok yang tersedia.
        $books = Book::where('stok', '>', 0)
            ->orderBy('judul')
            ->get(['id', 'judul', 'kode_buku', 'stok']);

        return inertia('Loans/Create', [
            'members' => $members,
            'books' => $books,
        ]);
    }

    /**
     * Menyimpan transaksi dan mengurangi stok secara atomik.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'book_id' => ['required', 'integer', 'exists:books,id'],
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota yang dipilih tidak ditemukan.',
            'book_id.required' => 'Buku wajib dipilih.',
            'book_id.exists' => 'Buku yang dipilih tidak ditemukan.',
        ]);

        DB::transaction(function () use ($validated) {
            // Kunci baris buku agar dua petugas tidak meminjam stok terakhir bersamaan.
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku ini sudah habis. Pilih buku lain.',
                ]);
            }

            Loan::create([
                'member_id' => $validated['member_id'],
                'book_id' => $book->id,
                'tanggal_pinjam' => now(),
                'tanggal_kembali_rencana' => now()->addDays(7),
                'status' => 'dipinjam',
            ]);

            $book->decrement('stok');
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil disimpan. Stok buku berkurang 1.');
    }

    /**
     * Mengembalikan buku, menyimpan denda final, dan menambah stok secara atomik.
     */
    public function kembalikan(Loan $loan)
    {
        $hasil = DB::transaction(function () use ($loan) {
            // Kunci transaksi untuk mencegah pengembalian ganda secara bersamaan.
            $loanTerkunci = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if ($loanTerkunci->status === 'dikembalikan' || $loanTerkunci->tanggal_kembali) {
                return ['error' => 'Buku ini sudah dikembalikan sebelumnya.'];
            }

            // Hitung di server sebelum mengisi tanggal_kembali.
            $hariTerlambat = $loanTerkunci->hari_terlambat;
            $denda = $hariTerlambat * Loan::DENDA_PER_HARI;

            $loanTerkunci->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => today()->toDateString(),
                'denda' => $denda,
            ]);

            // Kunci dan tambahkan stok buku tepat satu kali.
            $book = Book::whereKey($loanTerkunci->book_id)->lockForUpdate()->first();
            if ($book) {
                $book->increment('stok');
            }

            return [
                'hari_terlambat' => $hariTerlambat,
                'denda' => $denda,
            ];
        });

        if (isset($hasil['error'])) {
            return back()->withErrors(['loan' => $hasil['error']]);
        }

        $pesan = 'Buku berhasil dikembalikan. Stok buku bertambah 1.';
        if ($hasil['denda'] > 0) {
            $pesan .= ' Terlambat '.$hasil['hari_terlambat'].' hari, denda Rp'
                .number_format($hasil['denda'], 0, ',', '.').'.';
        }

        return back()->with('success', $pesan);
    }

}
