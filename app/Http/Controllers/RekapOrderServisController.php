<?php

namespace App\Http\Controllers;

use App\Services\RekapOrderServis;
use Illuminate\Http\Request;
use Spipu\Html2Pdf\Html2Pdf;

class RekapOrderServisController extends Controller
{
    public function __construct(private RekapOrderServis $rekap) {}

    public function index(Request $request)
    {
        return view('rekap.index', $this->data($request));
    }

    public function cetak(Request $request)
    {
        $pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [15, 10, 15, 10]);
        $pdf->pdf->SetTitle('Rekap Order Servis');
        $pdf->writeHTML(view('rekap.cetak', $this->data($request))->render());

        return response($pdf->output('rekap-order-servis.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="rekap-order-servis.pdf"');
    }

    private function data(Request $request): array
    {
        $filter = $request->validate(['bulan' => ['nullable', 'date_format:Y-m', 'regex:/^[1-9][0-9]{3}-[0-9]{2}$/']], [
            'bulan.date_format' => 'Bulan harus berformat YYYY-MM.',
            'bulan.regex' => 'Tahun harus memiliki empat digit dan minimal 1000.',
        ]);
        $bulan = $filter['bulan'] ?? now()->format('Y-m');
        $rekap = $this->rekap->bulanan($bulan);

        return compact('bulan', 'rekap');
    }
}
