<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class Loker extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'kode_loker',
//         'status',
//         'qr_token',
//         'token_expired_at',
//     ];

//     protected $casts = [
//         'token_expired_at' => 'datetime',
//     ];
// }

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Loker extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_loker',
        'status',
        'usage_status',
        'qr_token',
        'token_expired_at',
        'user_id', // ✅ tambahkan user_id agar bisa diisi melalui mass assignment
    ];

    protected $casts = [
        'token_expired_at' => 'datetime',
    ];

    /**
     * Relasi ke model User
     * Setiap loker dimiliki oleh satu user (saat dibuka)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penitipanSessions()
    {
        return $this->hasMany(PenitipanSession::class);
    }

    public function currentSession()
    {
        return $this->hasOne(\App\Models\PenitipanSession::class, 'loker_id')
                    ->where('status', 'aktif');
    }


}
