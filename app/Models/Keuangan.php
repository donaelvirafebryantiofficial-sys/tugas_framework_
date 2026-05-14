<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keuangan extends Model
{
    protected $table = 'keuangan';

    protected $fillable = [
        'jenis', 'kategori', 'keterangan',
        'jumlah', 'tanggal', 'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'decimal:2',
    ];

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public static function totalPemasukan(): float
    {
        return (float) self::where('jenis', 'pemasukan')->sum('jumlah');
    }

    public static function totalPengeluaran(): float
    {
        return (float) self::where('jenis', 'pengeluaran')->sum('jumlah');
    }

    public static function saldo(): float
    {
        return self::totalPemasukan() - self::totalPengeluaran();
    }
}
