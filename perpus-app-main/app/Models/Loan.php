<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Loan extends Model
{
    use HasFactory;

    // Tarif denda sesuai modul: Rp1.000 untuk setiap hari keterlambatan.
    public const DENDA_PER_HARI = 1000;

    protected $fillable = [
        'book_id',
        'member_id',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali',
        'status',
        'denda',
    ];

    protected $appends = ['hari_terlambat', 'perkiraan_denda'];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /** Jumlah hari keterlambatan; memakai tanggal kembali jika transaksi selesai. */
    protected function hariTerlambat(): Attribute
    {
        return Attribute::make(get: function () {
            if (! $this->tanggal_kembali_rencana) {
                return 0;
            }

            $jatuhTempo = Carbon::parse($this->tanggal_kembali_rencana)->startOfDay();
            $acuan = $this->tanggal_kembali
                ? Carbon::parse($this->tanggal_kembali)->startOfDay()
                : today();

            if ($acuan->lessThanOrEqualTo($jatuhTempo)) {
                return 0;
            }

            return (int) $jatuhTempo->diffInDays($acuan);
        });
    }

    /** Perkiraan denda yang berjalan; denda final disimpan saat pengembalian. */
    protected function perkiraanDenda(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->hari_terlambat * self::DENDA_PER_HARI,
        );
    }
}
