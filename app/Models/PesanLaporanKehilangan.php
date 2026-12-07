<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesanLaporanKehilangan extends Model
{
    protected $table = 'pesan_laporan_kehilangan';

    protected $primaryKey = 'id_pesan';

    public $timestamps = false;

    protected $fillable = [
        'id_laporan',
        'pengirim_role',
        'id_pengirim',
        'pesan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function adminPengirim(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'id_pengirim',
            'id_admin'
        );
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(
            LaporanKehilangan::class,
            'id_laporan',
            'id_laporan'
        );
    }
}
