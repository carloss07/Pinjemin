<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $totalAllItems = Item::count();

        $query = Item::with('category')->orderBy('IC');

        if ($request->filled('search')) {
            $search = trim((string) $request->string('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('IC', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('availability')) {
            $availability = (string) $request->string('availability');

            if ($availability === 'Perawatan') {
                $query->where('condition_status', 'perawatan');
            } elseif ($availability === 'Tersedia') {
                $query->where('condition_status', 'baik')
                    ->where('stock_available', '>', 0);
            } elseif ($availability === 'Terbatas') {
                $query->where('condition_status', 'baik')
                    ->where('stock_available', 1);
            }
        }

        $items = $query->get();

        return view('Item', compact('items', 'categories', 'totalAllItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['nullable', 'string', 'max:200'],
            'name' => ['nullable', 'string', 'max:200'],
            'type' => ['required', 'in:barang,ruangan,Barang,Ruangan'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'stock_total' => ['required', 'integer', 'min:1'],
            'condition_status' => ['required', 'in:baik,perawatan,rusak,Baik,Perawatan,Rusak'],
            'location' => ['required', 'string', 'max:150'],
            'specifications' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $namaItem = trim((string) ($validated['nama'] ?? $validated['name'] ?? ''));
        if ($namaItem === '') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['name' => 'Nama aset/item wajib diisi.']);
        }

        $type = strtolower((string) $validated['type']) === 'ruangan' ? 'ruangan' : 'barang';
        $stockTotal = $type === 'ruangan' ? 1 : (int) $validated['stock_total'];
        $rawCondition = strtolower(trim((string) $request->input('condition_status', 'baik')));
        $conditionStatus = in_array($rawCondition, ['baik', 'perawatan', 'rusak'], true)
            ? $rawCondition
            : 'baik';

        $stockAvailable = $conditionStatus === 'baik' ? $stockTotal : 0;

        $categoryId = $validated['category_id']
            ?? Category::where('name', $type === 'ruangan' ? 'Ruangan' : 'Elektronik')->value('id')
            ?? Category::value('id');

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        Item::create([
            'IC' => $this->generateNextCode(),
            'nama' => $namaItem,
            'jumlah' => $stockTotal,
            'type' => $type,
            'category_id' => $categoryId,
            'location' => $validated['location'],
            'stock_total' => $stockTotal,
            'stock_available' => $stockAvailable,
            'condition_status' => $conditionStatus,
            'specifications' => $validated['specifications'] ?? null,
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('items.index')->with('success', 'Katalog item berhasil ditambahkan.');
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'type' => ['required', 'in:barang,ruangan,Barang,Ruangan'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'stock_total' => ['required', 'integer', 'min:1'],
            'condition_status' => ['required', 'in:baik,perawatan,rusak,Baik,Perawatan,Rusak'],
            'location' => ['required', 'string', 'max:150'],
            'specifications' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $type = strtolower((string) $validated['type']) === 'ruangan' ? 'ruangan' : 'barang';
        $stockTotal = $type === 'ruangan' ? 1 : (int) $validated['stock_total'];
        $conditionStatus = strtolower((string) $validated['condition_status']);

        $usedStock = max(0, ($item->stock_total ?? $item->jumlah) - ($item->stock_available ?? $item->jumlah));
        $stockAvailable = $conditionStatus === 'baik'
            ? max(0, min($stockTotal, $stockTotal - $usedStock))
            : 0;

        $photoPath = $item->photo_path;
        if ($request->hasFile('photo')) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        $item->update([
            'nama' => $validated['name'],
            'jumlah' => $stockTotal,
            'type' => $type,
            'category_id' => $validated['category_id'] ?? $item->category_id,
            'location' => $validated['location'],
            'stock_total' => $stockTotal,
            'stock_available' => $stockAvailable,
            'condition_status' => $conditionStatus,
            'specifications' => $validated['specifications'] ?? null,
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('items.index')->with('success', 'Katalog item berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        try {
            // Cegah hapus jika masih ada transaksi aktif
            $hasActiveTransaction = $item->peminjaman()
                ->whereIn('status', ['pending', 'approved', 'borrowed', 'overdue'])
                ->exists();

            if ($hasActiveTransaction) {
                return redirect()
                    ->route('items.index')
                    ->with('error', 'Item sedang dalam transaksi aktif. Selesaikan transaksi atau ubah kondisinya menjadi Rusak atau Perawatan.')
                    ->with('error_item_id', $item->id);
            }

            // Hapus data peminjaman terkait yang sudah tidak aktif (misalnya data uji coba)
            $item->peminjaman()->delete();

            $photoPath = $item->photo_path;

            // Hapus record item dari tabel `item`
            $item->delete();

            // Hapus file foto jika tersimpan di storage publik
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }

            return redirect()
                ->route('items.index')
                ->with('success', 'Item berhasil dihapus dari katalog.');
        } catch (QueryException $e) {
            // Tetap tertangkap jika masih ada foreign key dari tabel lain
            return redirect()
                ->route('items.index')
                ->with('error', 'Item tidak dapat dihapus karena masih terkait data lain di database.')
                ->with('error_item_id', $item->id);
        }
    }

    private function generateNextCode(): string
    {
        $lastItem = Item::where('IC', 'like', 'AST-%')
            ->orderByRaw('CAST(SUBSTRING(IC, 5) AS UNSIGNED) DESC')
            ->first();

        $nextNumber = 1;
        if ($lastItem && preg_match('/^AST-(\d+)$/', (string) $lastItem->IC, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return 'AST-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
