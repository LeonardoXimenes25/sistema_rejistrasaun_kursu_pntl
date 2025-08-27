<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Kursu;
use App\Models\Kategoria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KursuReportController extends Controller
{
    public function exportPdf(Request $request)
    {
        $kategoriaId = $request->integer('kategoria_id');
        $year        = $request->integer('year');

        // Query + eager load + count M/F
        $query = Kursu::query()
            ->with(['materia', 'kategoria', 'tipu', 'fatin', 'fundu'])
            ->withCount([
                'partisipantes as count_m' => fn ($q) => $q->where('sexu', 'M'),
                'partisipantes as count_f' => fn ($q) => $q->where('sexu', 'F'),
            ]);

        if ($kategoriaId) {
            $query->where('kategoria_id', $kategoriaId);
        }

        if ($year) {
            // pakai tahun dari tanggal mulai; ganti ke data_remata bila perlu
            $query->whereYear('data_hahu', $year);
        }

        $kursus = $query->get()->map(function ($k) {
            $k->total = ($k->count_m ?? 0) + ($k->count_f ?? 0);
            return $k;
        });

        // Bangun heading dinamis
        $katName = $kategoriaId
            ? (Kategoria::find($kategoriaId)?->naran ?? '-')
            : 'Hotu-Hotu';

        $heading = 'Dadus Kursu ' . $katName;
        if ($year) {
            $heading .= ' ' . $year;
        }

        // Render PDF & stream ke browser
        $pdf = Pdf::loadView('reports.kursu_report', [
                'kursus'  => $kursus,
                'heading' => $heading,
            ])
            ->setPaper('A4', 'landscape');

        return $pdf->stream('laporan_kursu.pdf');
    }
}
