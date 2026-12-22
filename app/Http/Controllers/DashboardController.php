<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalJenisItem = DB::table('item')->count();
        $totalStokTersedia = (int) DB::table('item')->sum('stock_available');
        $totalStokKeseluruhan = (int) DB::table('item')->sum('stock_total');

        $totalPengajuan = DB::table('peminjaman')->count();
        $menungguCount = DB::table('peminjaman')->where('status', 'pending')->count();
        $sedangDipinjamCount = DB::table('peminjaman')
            ->whereIn('status', ['approved', 'borrowed', 'overdue'])
            ->count();
        $totalPengembalianCount = DB::table('peminjaman')
            ->where('status', 'returned')
            ->count();
        $ditolakCount = DB::table('peminjaman')
            ->where('status', 'rejected')
            ->count();

        // Tren peminjaman 6 bulan terakhir (berdasarkan mulai_pinjam / created_at)
        $trendLabels = [];
        $trendValues = [];
        $baseDate = Carbon::now()->startOfMonth();

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = (clone $baseDate)->subMonths($i);
            $monthEnd = (clone $monthStart)->endOfMonth();

            $trendLabels[] = $monthStart->locale('id')->translatedFormat('M');
            $trendValues[] = (int) DB::table('peminjaman')
                ->whereBetween(DB::raw('COALESCE(mulai_pinjam, created_at)'), [
                    $monthStart->toDateTimeString(),
                    $monthEnd->toDateTimeString(),
                ])
                ->count();
        }

        // Riwayat peminjaman terbaru + join ke mahasiswa & item
        $riwayat = DB::table('peminjaman as p')
            ->leftJoin('mahasiswa as m', 'p.nim', '=', 'm.id')
            ->leftJoin('item as i', 'p.IC', '=', 'i.id')
            ->select([
                'p.*',
                'm.nama as nama_mahasiswa',
                'm.nim as nim_mahasiswa',
                'm.prodi as prodi_mahasiswa',
                'i.nama as nama_item',
                'i.IC as kode_item',
                'i.type as tipe_item',
                'i.location as lokasi_item',
            ])
            ->orderByDesc('p.created_at')
            ->orderByDesc('p.id')
            ->limit(8)
            ->get();

        return view('Dashboard', [
            'totalJenisItem' => $totalJenisItem,
            'totalStokTersedia' => $totalStokTersedia,
            'totalStokKeseluruhan' => $totalStokKeseluruhan,
            'totalPengajuan' => $totalPengajuan,
            'menungguCount' => $menungguCount,
            'sedangDipinjamCount' => $sedangDipinjamCount,
            'totalPengembalianCount' => $totalPengembalianCount,
            'ditolakCount' => $ditolakCount,
            'trendLabels' => $trendLabels,
            'trendValues' => $trendValues,
            'riwayat' => $riwayat,
        ]);
    }
}
