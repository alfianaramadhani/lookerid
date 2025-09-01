<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatPenitipan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'riwayat_penitipan';

    protected $fillable = [
        'user_id',
        'loker_id',
        'start_time',
        'end_time',
        'durasi',
        'biaya',
    ];

    public function loker()
    {
        return $this->belongsTo(Loker::class);
    }
}
