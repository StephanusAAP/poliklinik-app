<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JadwalPeriksa extends Model
{
    protected $table = 'jadwal_periksa';

    protected $fillable = [
        'id_dokter',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    public function dokter()
    {
        return $this->belongsTo(User::class, 'id_dokter');
    }

    public function daftarPolis()
    {
        return $this->hasMany(DaftarPoli::class, 'id_jadwal');
    }

    public function tanggalBerikutnya(): Carbon
    {
        $daftarHari = [
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
            'Minggu' => 7,
        ];

        $sekarang = Carbon::now('Asia/Jakarta');

        $hariJadwal = $daftarHari[$this->hari];

        $selisihHari = (
            $hariJadwal - $sekarang->dayOfWeekIso + 7
        ) % 7;

        $tanggalJadwal = $sekarang->copy()->addDays($selisihHari);

        $jamSelesai = Carbon::parse(
            $tanggalJadwal->toDateString() . ' ' . $this->jam_selesai,
            'Asia/Jakarta'
        );

        if ($selisihHari === 0 && $sekarang->gte($jamSelesai)) {
            $tanggalJadwal->addWeek();
        }

        return $tanggalJadwal->startOfDay();
    }
}
