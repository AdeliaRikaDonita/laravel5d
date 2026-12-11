<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adoption;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function rows(Request $request)
    {
        return Adoption::with(['user', 'pet.category', 'payment'])
            ->when($request->from, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->payment_status, fn ($q, $v) => $q->whereHas('payment', fn ($p) => $p->where('status', $v)))
            ->when($request->category_id, fn ($q, $v) => $q->whereHas('pet', fn ($p) => $p->where('category_id', $v)))
            ->latest()
            ->get();
    }

    private function summary($rows): array
    {
        $paid = $rows->filter(fn ($a) => $a->payment && $a->payment->status === 'paid');

        return [
            'total' => $rows->count(),
            'approved' => $rows->where('status', 'approved')->count(),
            'completed' => $paid->count(),
            'revenue' => $paid->sum(fn ($a) => $a->payment->amount),
        ];
    }

    private function chart($rows): array
    {
        $grouped = $rows->groupBy(fn ($a) => $a->created_at->format('Y-m'))->sortKeys();

        $labels = [];
        $totals = [];
        $completed = [];

        foreach ($grouped as $key => $items) {
            $labels[] = Carbon::createFromFormat('Y-m-d', $key . '-01')->translatedFormat('M Y');
            $totals[] = $items->count();
            $completed[] = $items->filter(fn ($a) => $a->payment && $a->payment->status === 'paid')->count();
        }

        return compact('labels', 'totals', 'completed');
    }

    public function index(Request $request)
    {
        $rows = $this->rows($request);
        $summary = $this->summary($rows);
        $chart = $this->chart($rows);
        $categories = Category::orderBy('name')->get();

        return view('admin.reports.index', compact('rows', 'summary', 'chart', 'categories'));
    }

    public function pdf(Request $request)
    {
        $rows = $this->rows($request);
        $summary = $this->summary($rows);

        return Pdf::loadView('admin.reports.pdf', [
            'rows' => $rows,
            'summary' => $summary,
            'from' => $request->from,
            'to' => $request->to,
        ])->setPaper('a4', 'landscape')
          ->download('laporan-adopsi-' . now()->format('Ymd') . '.pdf');
    }

    public function csv(Request $request)
    {
        $rows = $this->rows($request);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Tanggal', 'Pengaju', 'Hewan', 'Kategori', 'Status Adopsi', 'Status Pembayaran', 'Nominal'], ';', '"', '');

            foreach ($rows as $i => $a) {
                fputcsv($out, [
                    $i + 1,
                    $a->created_at->format('d-m-Y'),
                    $a->user->name,
                    $a->pet->name,
                    $a->pet->category->name,
                    $a->status_label,
                    $a->payment ? $a->payment->status_label : '-',
                    $a->payment ? $a->payment->amount : 0,
                ], ';', '"', '');
            }

            fclose($out);
        }, 'laporan-adopsi-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}