<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'required|string',
            'id_pasien' => 'required|exists:users,id',
        ]);

        $antrianAktif = DaftarPoli::where('id_pasien', $request->id_pasien)
            ->whereDoesntHave('periksas')
            ->first();

        if ($antrianAktif) {
            return redirect()
                ->back()
                ->with('message', 'Gagal mendaftar! Anda masih memiliki antrian aktif yang belum selesai diperiksa.')
                ->with('type', 'error');
        }

        DB::transaction(function () use ($request) {

            $jadwal = JadwalPeriksa::lockForUpdate()
                ->findOrFail($request->id_jadwal);

            $tanggalJadwal = $jadwal->tanggalBerikutnya()
                ->toDateString();

            $nomorTerakhir = DaftarPoli::where(
                'id_jadwal',
                $jadwal->id
            )
                ->whereDate('tanggal_jadwal', $tanggalJadwal)
                ->max('no_antrian') ?? 0;

            DaftarPoli::create([
                'id_pasien' => $request->id_pasien,
                'id_jadwal' => $jadwal->id,
                'tanggal_jadwal' => $tanggalJadwal,
                'keluhan' => $request->keluhan,
                'no_antrian' => $nomorTerakhir + 1,
            ]);
        }, 3);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}
