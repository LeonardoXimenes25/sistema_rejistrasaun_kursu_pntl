<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Polisia;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PolisiaReportController extends Controller
{
    public function exportPdf(Request $request)
    {
        $query = Polisia::query()->with(['diviza', 'unidade', 'departamentu']);

        if ($request->filled('diviza_id')) {
            $query->where('diviza_id', $request->diviza_id);
        }

        if ($request->filled('unidade_id')) {
            $query->where('unidade_id', $request->unidade_id);
        }

        if ($request->filled('departamentu_id')) {
            $query->where('departamentu_id', $request->departamentu_id);
        }

        $polisias = $query->get();

        $pdf = Pdf::loadView('reports.polisia', compact('polisias'))
            ->setPaper('A4', 'landscape');

        return $pdf->stream('Relatoriu_Polisia.pdf');
    }
}
