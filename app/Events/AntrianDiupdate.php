<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AntrianDiupdate implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $idJadwal;
    public $tanggalJadwal;
    public $nomorSekarang;

    public function __construct(
        $idJadwal,
        $tanggalJadwal,
        $nomorSekarang
    ) {
        $this->idJadwal = $idJadwal;
        $this->tanggalJadwal = $tanggalJadwal;
        $this->nomorSekarang = $nomorSekarang;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel(
                'antrian.' . $this->idJadwal . '.' . $this->tanggalJadwal
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'AntrianDiupdate';
    }
}
