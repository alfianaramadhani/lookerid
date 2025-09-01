<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PenitipanDimulai implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $lokerId;
    public $startTime;
    public $durasi;

    /**
     * Create a new event instance.
     *
     * @param int $lokerId
     * @param string $startTime
     * @param int $durasi (dalam menit)
     */
    public function __construct($lokerId, $startTime, $durasi)
    {
        $this->lokerId = $lokerId;
        $this->startTime = $startTime;
        $this->durasi = $durasi;
    }

    /**
     * Tentukan channel broadcast
     */
    public function broadcastOn(): Channel
    {
        // Bisa diganti ke PrivateChannel kalau mau autentikasi user
        return new Channel('penitipan-channel');
    }

    /**
     * Nama event di sisi client
     */
    public function broadcastAs()
    {
        return 'penitipan-dimulai';
    }

    /**
     * Data yang dikirim ke client
     */
    public function broadcastWith()
    {
        return [
            'lokerId'   => $this->lokerId,
            'startTime' => $this->startTime,
            'durasi'    => $this->durasi
        ];
    }
}
