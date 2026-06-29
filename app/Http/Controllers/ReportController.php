<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Sale;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Live filter (tanpa simpan)
        $query = Sale::with(['saleDetails.product']);

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal', '<=', $request->sampai_tanggal);
        }

        $sales = $query->orderBy('tanggal', 'desc')->get();

        $totalTransaksi  = $sales->count();
        $totalPendapatan = $sales->sum('total_harga');

        $savedReports = Report::with('creator')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reports.index', compact(
            'sales',
            'totalTransaksi',
            'totalPendapatan',
            'savedReports'
        ));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(StoreReportRequest $request)
    {
        Report::create(array_merge(
            $request->validated(),
            [
                'created_by' => Auth::id(),
            ]
        ));

        return redirect()->route('reports.index')
            ->with('success', 'Laporan berhasil disimpan.');
    }

    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        return view('reports.edit', compact('report'));
    }

    public function update(UpdateReportRequest $request, Report $report)
    {
        $report->update($request->validated());

        return redirect()->route('reports.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        $report->delete();

        return redirect()->route('reports.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function print(Report $report)
    {
        return view('reports.print', compact('report'));
    }

    public function printLive(Request $request)
    {
        $query = Sale::with(['saleDetails.product']);

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal', '<=', $request->sampai_tanggal);
        }

        $sales = $query->orderBy('tanggal', 'desc')->get();

        $totalTransaksi  = $sales->count();
        $totalPendapatan = $sales->sum('total_harga');

        return view('reports.print_live', compact(
            'sales',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }
}