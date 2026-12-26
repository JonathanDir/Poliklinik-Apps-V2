<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function excel(string $dataset)
    {
        $report = $this->report($dataset);

        return Excel::download(
            new ReportExport($report['sheet'], $report['headings'], $report['rows']),
            $report['filename'].'.xlsx',
        );
    }

    public function pdf(string $dataset)
    {
        $report = $this->report($dataset);
        $rows = $report['rows'];

        if ($dataset === 'obat') {
            $rows = array_map(function (array $row): array {
                $row[4] = 'Rp '.number_format((int) $row[4], 0, ',', '.');

                return $row;
            }, $rows);
        }

        return Pdf::loadView('admin.exports.pdf', [
            ...$report,
            'rows' => $rows,
            'generatedAt' => now()->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i'),
        ])->setPaper('a4', 'landscape')->download($report['filename'].'.pdf');
    }

    private function report(string $dataset): array
    {
        abort_unless(in_array($dataset, ['dokter', 'pasien', 'obat'], true), 404);

        if ($dataset === 'dokter') {
            $rows = User::query()->where('role', 'dokter')->with('poli')->withCount('jadwalPeriksas')->orderBy('nama')->get()
                ->values()->map(fn (User $dokter, int $index) => [
                    $index + 1,
                    $dokter->nama,
                    $dokter->email,
                    $dokter->no_hp ?: '-',
                    $dokter->poli?->nama_poli ?? 'Belum ditempatkan',
                    $dokter->jadwal_periksas_count,
                ])->all();

            return ['sheet' => 'Data Dokter', 'filename' => 'data-dokter', 'title' => 'Data Dokter', 'headings' => ['No.', 'Nama dokter', 'Email', 'No. telepon', 'Poli', 'Sesi praktik'], 'rows' => $rows];
        }

        if ($dataset === 'pasien') {
            $rows = User::query()->where('role', 'pasien')->orderBy('nama')->get()
                ->values()->map(fn (User $pasien, int $index) => [
                    $index + 1,
                    $pasien->nama,
                    $pasien->nim ?: '-',
                    $pasien->no_rm ?: '-',
                    $pasien->email,
                    $pasien->no_hp ?: '-',
                    $pasien->created_at?->format('d-m-Y') ?: '-',
                ])->all();

            return ['sheet' => 'Data Pasien', 'filename' => 'data-pasien', 'title' => 'Data Pasien', 'headings' => ['No.', 'Nama pasien', 'NIM', 'No. rekam medis', 'Email', 'No. telepon', 'Terdaftar'], 'rows' => $rows];
        }

        $rows = Obat::query()->orderBy('nama_obat')->get()
            ->values()->map(fn (Obat $obat, int $index) => [
                $index + 1,
                $obat->nama_obat,
                $obat->kemasan ?: '-',
                (int) $obat->stok,
                (int) $obat->harga,
            ])->all();

        return ['sheet' => 'Data Obat', 'filename' => 'data-obat', 'title' => 'Data Obat', 'headings' => ['No.', 'Nama obat', 'Kemasan', 'Stok', 'Harga (Rp)'], 'rows' => $rows];
    }
}
