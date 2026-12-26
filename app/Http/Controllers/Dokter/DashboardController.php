<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $doctorId = Auth::id();
        $today = today();
        $dayOrder = "CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 WHEN 'Minggu' THEN 7 ELSE 8 END";

        $jadwals = JadwalPeriksa::query()
            ->where('id_dokter', $doctorId)
            ->orderByRaw($dayOrder)
            ->orderBy('jam_mulai')
            ->get();

        $todayQueue = DaftarPoli::query()
            ->whereDate('tanggal_periksa', $today)
            ->whereHas('jadwalPeriksa', fn ($query) => $query->where('id_dokter', $doctorId));

        return view('dokter.dashboard', [
            'jadwals' => $jadwals,
            'todayCount' => (clone $todayQueue)->count(),
            'waitingCount' => (clone $todayQueue)->where('status', 'menunggu')->count(),
            'completedCount' => (clone $todayQueue)->where('status', 'selesai')->count(),
            'todayAppointments' => (clone $todayQueue)
                ->with(['pasien', 'jadwalPeriksa'])
                ->orderBy('no_antrian')
                ->limit(5)
                ->get(),
        ]);
    }
}
