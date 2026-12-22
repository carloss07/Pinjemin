<?php
namespace App\Http\Controllers;
use App\Models\Laporan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaporanController extends Controller {
    public function index(): JsonResponse {
        $items = Laporan::query()
            ->orderByDesc('tanggal_awal')
            ->get()
            ->map(fn (Laporan $l) => [
                'id'            => $l->id,
                'nama_laporan'  => $l->nama_laporan,
                'tanggal_awal'  => $l->tanggal_awal->format('Y-m-d'),
                'tanggal_akhir' => $l->tanggal_akhir->format('Y-m-d'),
                'has_file'      => $this->fileAvailable($l->path),
            ]);
        return response()->json($items);
    }

    public function store(Request $request): JsonResponse {
        $data = $request->validate([
            'nama_laporan'  => 'required|string|max:100',
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);
        return response()->json(Laporan::create($data), 201);
    }

    public function update(Request $request, Laporan $laporan): JsonResponse {
        $data = $request->validate([
            'nama_laporan'  => 'required|string|max:100',
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);
        $laporan->update($data);
        return response()->json([
            'id'            => $laporan->id,
            'nama_laporan'  => $laporan->nama_laporan,
            'tanggal_awal'  => $laporan->tanggal_awal->format('Y-m-d'),
            'tanggal_akhir' => $laporan->tanggal_akhir->format('Y-m-d'),
        ]);
    }

    public function destroy(Laporan $laporan): Response {
        if ($laporan->path && ! $this->isUrl($laporan->path)) {
            Storage::delete($laporan->path);
        }
        $laporan->delete();
        return response()->noContent();
    }

    private function isUrl(string $path): bool {
        return Str::startsWith($path, ['http://', 'https://']);
    }

    private function fileAvailable(?string $path): bool {
        if (! $path) return false;
        return $this->isUrl($path) || Storage::exists($path);
    }
}