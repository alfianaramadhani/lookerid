<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'penitipan_session_id',
        'invoice_number',
        'amount',
        'issued_at',
    ];

    // Jika ada relasi, tambahkan di sini
    public function penitipanSession()
    {
        return $this->belongsTo(PenitipanSession::class);
    }
}
