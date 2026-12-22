<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataController extends Controller
{
    public function index()
    {
        return view('Laporan');
    }

    public function data(Request $request)
    {
        $request->validate([
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after_or_equal:startDate',
        ]);

        $start = Carbon::parse($request->startDate)->startOfDay();
        $end   = Carbon::parse($request->endDate)->addDay()->startOfDay();

        $denda = $this->denda($start, $end);

        return response()->json([
            'ringkasan'  => $this->ringkasan($start, $end),
            'peminjaman' => $this->peminjamanPerHari($start, $end),
            'ruangan'    => $this->ruangan($start, $end),
            'denda'      => [
                'daftar' => $denda,
                'total'  => $denda->sum('nominal_denda'),
            ],
        ]);
    }

    private function ringkasan(Carbon $start, Carbon $end): array
    {
        $row = DB::table('peminjaman')
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end)
            ->selectRaw("COALESCE(SUM(status = 'returned'), 0) as total_dikembalikan")
            ->selectRaw("COALESCE(SUM(status = 'overdue'), 0) as sedang_overdue")
            ->first();

        return [
            'total_dikembalikan' => (int) ($row->total_dikembalikan ?? 0),
            'sedang_overdue'     => (int) ($row->sedang_overdue ?? 0),
        ];
    }

    private function peminjamanPerHari(Carbon $start, Carbon $end): array
    {
        $rows = DB::table('peminjaman')
            ->selectRaw('WEEKDAY(created_at) as hari, COUNT(*) as total')
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end)
            ->groupBy('hari')
            ->pluck('total', 'hari');

        return [
            'labels' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            'data'   => collect(range(0, 6))
                ->map(fn ($i) => (int) $rows->get($i, 0))
                ->all(),
        ];
    }

    private function denda(Carbon $start, Carbon $end)
    {
        return DB::table('peminjaman')
            ->leftJoin('mahasiswa', 'mahasiswa.id', '=', 'peminjaman.nim')
            ->leftJoin('item', 'item.id', '=', 'peminjaman.IC')
            ->select([
                'peminjaman.id',
                DB::raw("COALESCE(mahasiswa.nama, '-') as nama_peminjam"),
                DB::raw("COALESCE(item.IC, '-') as kode_objek_peminjaman"),
                DB::raw("COALESCE(peminjaman.denda, 0) as nominal_denda"),
                DB::raw("CASE WHEN COALESCE(peminjaman.denda, 0) > 0 AND peminjaman.status = 'returned' THEN 'L' WHEN COALESCE(peminjaman.denda, 0) > 0 THEN 'B' ELSE '-' END as status_denda"),
                'peminjaman.created_at',
            ])
            ->where('peminjaman.created_at', '>=', $start)
            ->where('peminjaman.created_at', '<', $end)
            ->where('peminjaman.denda', '>', 0)
            ->get();
    }

    private function ruangan(Carbon $start, Carbon $end): array
    {
        $rows = DB::table('item')
            ->leftJoin('peminjaman', function ($join) use ($start, $end) {
                $join->on('peminjaman.IC', '=', 'item.id')
                    ->where('peminjaman.created_at', '>=', $start)
                    ->where('peminjaman.created_at', '<', $end);
            })
            ->where('item.type', 'ruangan')
            ->selectRaw('item.nama as nama, COUNT(peminjaman.id) as total')
            ->groupBy('item.id', 'item.nama')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $rows->pluck('nama'),
            'data'   => $rows->pluck('total'),
        ];
    }
}