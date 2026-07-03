<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReportModel;

class ReportStatusController extends Controller
{
    public function __invoke(Request $request)
    {
        // Pencarian berdasarkan kode laporan
        if ($request->filled('kode_laporan')) {
            $report = ReportModel::where('kode_laporan', $request->kode_laporan)->first();

            if (!$report) {
                return response()->json(['message' => 'Laporan tidak ditemukan'], 404);
            }

            return response()->json([
                'kode_laporan' => $report->kode_laporan,
                'nama' => $report->name,
                'contact' => $report->contact ?? '-',
                'category' => $report->category,
                'status' => $report->status,
                'deskripsi' => $report->message,
                'tanggal' => $report->created_at->format('d-m-Y'),
            ]);
        }

        // Pencarian berdasarkan nama dan kategori, case-insensitive
        if ($request->filled('name') && $request->filled('category')) {
            $name = trim($request->name);
            $category = strtolower(trim($request->category));

            $reports = ReportModel::when($category !== 'all', function ($query) use ($category) {
                $query->whereRaw('LOWER(category) = ?', [$category]);
            })
                ->where('name', 'like', "%$name%")
                ->orderBy('created_at', 'desc')
                ->get();


            if ($reports->isEmpty()) {
                return response()->json(['message' => 'Tidak ada laporan ditemukan'], 404);
            }

            return response()->json($reports->map(function ($r) {
                return [
                    'kode_laporan' => $r->kode_laporan,
                    'nama' => $r->name,
                    'contact' => $r->contact ?? '-',
                    'category' => $r->category,
                    'status' => $r->status,
                    'deskripsi' => $r->message,
                    'tanggal' => $r->created_at->format('d-m-Y'),
                ];
            }));
        }

        return response()->json(['message' => 'Data tidak valid'], 400);
    }
}
