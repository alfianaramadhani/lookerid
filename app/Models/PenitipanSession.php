<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;  // <-- tambahkan ini
use Carbon\CarbonInterval;

class PenitipanSession extends Model
{
    use HasFactory, SoftDeletes;  

    protected $fillable = [
        'user_id',
        'loker_id',
        'start_time',
        'end_time',
        'durasi',
        'biaya',
        'status'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function loker()
    {
        return $this->belongsTo(Loker::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function getDurasiFormattedAttribute()
    {
        if (!$this->durasi) {
            return '-';
        }

        // durasi disimpan dalam menit, konversi ke detik
        $totalSeconds = $this->durasi * 60;

        $interval = CarbonInterval::seconds($totalSeconds)->cascade();

        return trim(sprintf(
            '%s jam %s menit %s detik',
            $interval->h,
            $interval->i,
            $interval->s
        ));
    }

    // PenitipanSession.php
    public function payment()
    {
        return $this->hasOne(\App\Models\Payment::class, 'penitipan_session_id');
    }

}
