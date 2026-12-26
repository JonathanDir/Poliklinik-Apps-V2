<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'jumlahDokter' => User::where('role', 'dokter')->count(),
            'jumlahPasien' => User::where('role', 'pasien')->count(),
            'jumlahPoli' => Poli::count(),
            'jumlahObat' => Obat::count(),
            'obats' => Obat::query()->orderBy('nama_obat')->get(),
        ]);
    }
}
