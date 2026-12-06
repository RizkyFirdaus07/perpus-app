<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $statistik = [
            'total_buku' => Book::count(),
            'total_stok' => (int) Book::sum('stok'),
            'total_anggota' => Member::count(),
            'sedang_dipinjam' => Loan::where('status', 'dipinjam')->count(),
            'terlambat' => Loan::where('status', 'dipinjam')
                ->whereDate('tanggal_kembali_rencana', '<', today()->toDateString())
                ->count(),
            'total_denda' => (int) Loan::sum('denda'),
        ];

        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $label = [];
        $jumlah = [];

        for ($i = 5; $i >= 0; $i--) {
            $awal = today()->startOfMonth()->subMonths($i);
            $akhir = $awal->copy()->endOfMonth();
            $label[] = $namaBulan[$awal->month - 1].' '.$awal->year;
            $jumlah[] = Loan::whereBetween('tanggal_pinjam', [
                $awal->toDateString(),
                $akhir->toDateString(),
            ])->count();
        }

        return inertia('Dashboard', [
            'statistik' => $statistik,
            'grafik' => [
                'label' => $label,
                'jumlah' => $jumlah,
            ],
        ]);
    }
}
