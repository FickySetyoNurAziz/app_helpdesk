<?php

namespace App\Http\Controllers;

use App\Models\ReportModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = ReportModel::query();

        $search = strtolower($request->query('search', ''));
        $status = $request->query('status', '');
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 10);

        if ($status) {
            $query->whereRaw('LOWER(status) = ?', [strtolower($status)]);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->whereRaw('LOWER(kode_laporan) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(status) LIKE ?', [$like]);
            });
        }

        $total = $query->count();

        $reports = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        $data = $reports->map(function ($item) {
            return [
                'id' => $item->id,
                'kode' => $item->kode_laporan,
                'name' => $item->name,
                'contact' => $item->contact ?? '-',
                'category' => $item->category,
                'tanggal' => $item->created_at->format('Y-m-d'),
                'status' => $item->status,
            ];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
        ]);
    }

    public function verifikasi(Request $request)
    {
        $query = ReportModel::where('status', 'Verifikasi');

        $search = strtolower($request->query('search', ''));
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 10);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->whereRaw('LOWER(kode_laporan) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$like]);
            });
        }

        $total = $query->count();

        $reports = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        $data = $reports->map(function ($item) {
            return [
                'id' => $item->id,
                'kode' => $item->kode_laporan,
                'name' => $item->name,
                'contact' => $item->contact ?? '-',
                'category' => $item->category,
                'tanggal' => $item->created_at->format('Y-m-d'),
                'status' => $item->status,
            ];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
        ]);
    }

    public function proccess(Request $request)
    {
        $query = ReportModel::where('status', 'Proses');

        $search = strtolower($request->query('search', ''));
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 10);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->whereRaw('LOWER(kode_laporan) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$like]);
            });
        }

        $total = $query->count();

        $reports = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        $data = $reports->map(function ($item) {
            return [
                'id' => $item->id,
                'kode' => $item->kode_laporan,
                'name' => $item->name,
                'contact' => $item->contact ?? '-',
                'category' => $item->category,
                'tanggal' => $item->created_at->format('Y-m-d'),
                'status' => $item->status,
            ];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
        ]);
    }

    public function gagal(Request $request)
    {
        $query = ReportModel::where('status', 'Gagal');

        $search = strtolower($request->query('search', ''));
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 10);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->whereRaw('LOWER(kode_laporan) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$like]);
            });
        }

        $total = $query->count();

        $reports = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        $data = $reports->map(function ($item) {
            return [
                'id' => $item->id,
                'kode' => $item->kode_laporan,
                'name' => $item->name,
                'contact' => $item->contact ?? '-',
                'category' => $item->category,
                'tanggal' => $item->created_at->format('Y-m-d'),
                'status' => $item->status,
            ];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
        ]);
    }

    public function selesai(Request $request)
    {
        $query = ReportModel::where('status', 'Selesai');

        $search = strtolower($request->query('search', ''));
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 10);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->whereRaw('LOWER(kode_laporan) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$like]);
            });
        }

        $total = $query->count();

        $reports = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        $data = $reports->map(function ($item) {
            return [
                'id' => $item->id,
                'kode' => $item->kode_laporan,
                'name' => $item->name,
                'contact' => $item->contact ?? '-',
                'category' => $item->category,
                'tanggal' => $item->created_at->format('Y-m-d'),
                'status' => $item->status,
            ];
        });

        return response()->json([
            'data' => $data,
            'total' => $total,
        ]);
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:reports,id',
            'status' => 'required|string|in:Verifikasi,Proses,Gagal,Selesai',
        ]);

        $report = ReportModel::find($request->id);
        $report->status = $request->status;
        $report->save();

        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:25',
            'contact' => 'nullable|string|max:25',
            'category' => 'required|string',
            'message' => 'required|string',
            'attachments.*' => 'nullable|file|max:2048',
            'attachments' => 'nullable|array|max:3',
        ]);

        $paths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $paths[] = $file->store('attachments', 'public');
            }
        }

        ReportModel::create([
            'kode_laporan' => strtoupper(Str::random(10)),
            'name' => $validated['name'],
            'contact' => $validated['contact'] ?? null,
            'category' => $validated['category'],
            'message' => $validated['message'],
            'attachment' => $paths,
        ]);

        return back()->with('success', 'Laporan berhasil dikirim.');
    }

    public function search(Request $request)
    {
        $page = (int) $request->query('page', 1);
        $limit = (int) $request->query('limit', 3);

        if ($request->filled('kode_laporan')) {
            $report = ReportModel::where('kode_laporan', $request->kode_laporan)->first();

            if (!$report) {
                return response()->json(['message' => 'Laporan tidak ditemukan'], 404);
            }

            return response()->json([
                'kode_laporan' => $report->kode_laporan,
                'nama' => $report->name,
                'contact' => $report->username ?? '-',
                'status' => $report->status,
                'deskripsi' => $report->message,
                'tanggal' => $report->created_at->format('d-m-Y'),
            ]);
        }

        if ($request->filled('name') && $request->filled('category')) {
            $name = strtolower(trim($request->name));
            $category = strtolower(trim($request->category));

            $reports = ReportModel::when($category !== 'all', fn($q) =>
                $q->whereRaw('LOWER(category) = ?', [$category]))
                ->whereRaw('LOWER(name) LIKE ?', ["%{$name}%"])
                ->orderByDesc('created_at')
                ->paginate($limit, ['*'], 'page', $page);

            if ($reports->isEmpty()) {
                return response()->json(['message' => 'Tidak ada laporan ditemukan'], 404);
            }

            $formattedData = $reports->getCollection()->map(function ($r) {
                return [
                    'kode_laporan' => $r->kode_laporan,
                    'nama' => $r->name,
                    'contact' => $r->username ?? '-',
                    'category' => $r->instansi,
                    'status' => $r->status,
                    'deskripsi' => $r->message,
                    'tanggal' => $r->created_at->format('d-m-Y'),
                ];
            });

            return response()->json([
                'data' => $formattedData,
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'per_page' => $reports->perPage(),
                'total' => $reports->total(),
            ]);
        }
    }

    public function show($id)
    {
        $report = ReportModel::findOrFail($id);

        return Inertia::render('report-detail', [
            'report' => [
                'id' => $report->id,
                'kode_laporan' => $report->kode_laporan,
                'nama' => $report->name,
                'contact' => $report->username ?? '-',
                'category' => $report->instansi,
                'status' => $report->status,
                'deskripsi' => $report->message,
                'tanggal' => $report->created_at->format('d-m-Y'),
                'lampiran' => $report->attachment ?? [],
            ]
        ]);
    }
}