<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'penitipan_session_id',
        'amount',
        'status',
    ];

    // Relasi ke PenitipanSession
    public function session()
    {
        return $this->belongsTo(PenitipanSession::class, 'penitipan_session_id');
    }

    public function penitipanSession()
    {
        return $this->belongsTo(\App\Models\PenitipanSession::class, 'penitipan_session_id');
    }

}
