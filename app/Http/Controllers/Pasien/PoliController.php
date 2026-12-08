<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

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

        $jumlahSudahDaftar = DaftarPoli::where(
            'id_jadwal',
            $request->id_jadwal
        )->count();

        // Menentukan tanggal jadwal pemeriksaan
        $jadwal = JadwalPeriksa::findOrFail($request->id_jadwal);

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

        $hariJadwal = $daftarHari[$jadwal->hari];

        $selisihHari = (
            $hariJadwal - $sekarang->dayOfWeekIso + 7
        ) % 7;

        $tanggalJadwal = $sekarang->copy()->addDays($selisihHari);

        $jamSelesai = Carbon::parse(
            $tanggalJadwal->toDateString() . ' ' . $jadwal->jam_selesai,
            'Asia/Jakarta'
        );

        if ($selisihHari === 0 && $sekarang->gte($jamSelesai)) {
            $tanggalJadwal->addWeek();
        }

        // Simpan pendaftaran
        DaftarPoli::create([
            'id_pasien' => $request->id_pasien,
            'id_jadwal' => $request->id_jadwal,
            'tanggal_jadwal' => $tanggalJadwal->toDateString(),
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}
