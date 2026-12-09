<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $antrianAktif = DaftarPoli::with('jadwalPeriksa.dokter.poli')
            ->where('id_pasien', Auth::id())
            ->whereDoesntHave('periksas')
            ->first();

        $antrianSekarang = 0;

        if ($antrianAktif) {
            $antrianSekarang = DaftarPoli::where(
                'id_jadwal',
                $antrianAktif->id_jadwal
            )
                ->whereDate(
                    'tanggal_jadwal',
                    $antrianAktif->tanggal_jadwal->toDateString()
                )
                ->whereHas('periksas')
                ->max('no_antrian') ?? 0;
        }

        $jadwals = JadwalPeriksa::with('dokter.poli')->get();

        foreach ($jadwals as $jadwal) {

            $jadwal->tanggal_tampilan = $jadwal->tanggalBerikutnya();

            $jadwal->antrian_sekarang = DaftarPoli::where(
                'id_jadwal',
                $jadwal->id
            )
                ->whereDate(
                    'tanggal_jadwal',
                    $jadwal->tanggal_tampilan->toDateString()
                )
                ->whereHas('periksas')
                ->max('no_antrian') ?? 0;
        }

        return view('pasien.dashboard', compact(
            'antrianAktif',
            'antrianSekarang',
            'jadwals'
        ));
    }
}
