<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * Display a listing of equipments.
     */
    public function index(Request $request): View
    {
        $query = Equipment::with('category')->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $equipments = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('namaKategori')->get();

        return view('admin.equipments.index', compact('equipments', 'categories'));
    }

    /**
     * Show the form for creating a new equipment.
     */
    public function create(): View
    {
        $categories = Category::orderBy('namaKategori')->get();

        return view('admin.equipments.create', compact('categories'));
    }

    /**
     * Store a newly created equipment in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,idCategory'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'],
            'gambar_url' => ['nullable', 'url', 'max:500'],
            'hargaSewa' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'tampilDiKatalog' => ['boolean'],
        ], [
            'category_id.required' => 'Pilih kategori peralatan.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'nama.required' => 'Nama peralatan wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, webp, atau svg.',
            'gambar.max' => 'Ukuran file gambar maksimal 5MB.',
            'hargaSewa.required' => 'Harga sewa per hari wajib diisi.',
            'hargaSewa.min' => 'Harga sewa tidak boleh bernilai negatif.',
            'stok.required' => 'Jumlah stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
        ]);

        $validated['tampilDiKatalog'] = $request->boolean('tampilDiKatalog', true);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('equipments', 'public');
            $validated['gambar'] = $path;
        } elseif ($request->filled('gambar_url')) {
            $validated['gambar'] = $request->input('gambar_url');
        } else {
            $validated['gambar'] = null;
        }

        unset($validated['gambar_url']);

        $equipment = Equipment::create($validated);

        return redirect()->route('admin.equipments.index')
            ->with('success', "Peralatan '{$equipment->nama}' berhasil ditambahkan ke inventaris.");
    }

    /**
     * Show the form for editing the specified equipment.
     */
    public function edit(Equipment $equipment): View
    {
        $categories = Category::orderBy('namaKategori')->get();

        return view('admin.equipments.edit', compact('equipment', 'categories'));
    }

    /**
     * Update the specified equipment in storage.
     */
    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,idCategory'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'],
            'gambar_url' => ['nullable', 'url', 'max:500'],
            'hargaSewa' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'tampilDiKatalog' => ['boolean'],
        ], [
            'category_id.required' => 'Pilih kategori peralatan.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'nama.required' => 'Nama peralatan wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, webp, atau svg.',
            'gambar.max' => 'Ukuran file gambar maksimal 5MB.',
            'hargaSewa.required' => 'Harga sewa per hari wajib diisi.',
            'stok.required' => 'Jumlah stok wajib diisi.',
        ]);

        $validated['tampilDiKatalog'] = $request->boolean('tampilDiKatalog');

        if ($request->hasFile('gambar')) {
            if ($equipment->gambar && !str_starts_with($equipment->gambar, 'http') && Storage::disk('public')->exists($equipment->gambar)) {
                Storage::disk('public')->delete($equipment->gambar);
            }
            $path = $request->file('gambar')->store('equipments', 'public');
            $validated['gambar'] = $path;
        } elseif ($request->filled('gambar_url')) {
            $validated['gambar'] = $request->input('gambar_url');
        } elseif ($request->boolean('hapus_gambar')) {
            if ($equipment->gambar && !str_starts_with($equipment->gambar, 'http') && Storage::disk('public')->exists($equipment->gambar)) {
                Storage::disk('public')->delete($equipment->gambar);
            }
            $validated['gambar'] = null;
        }

        unset($validated['gambar_url'], $validated['hapus_gambar']);

        $equipment->update($validated);

        return redirect()->route('admin.equipments.index')
            ->with('success', "Data peralatan '{$equipment->nama}' berhasil diperbarui.");
    }

    /**
     * Remove the specified equipment from storage.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        // Check if equipment is currently in an active or reserved rental
        $activeRentalsCount = $equipment->rentalDetails()
            ->whereHas('rental', function ($query) {
                $query->whereIn('statusPenyewaan', ['Dipesan', 'Disewa'])
                      ->where('keputusanPengajuan', '!=', 'Ditolak');
            })
            ->count();

        if ($activeRentalsCount > 0) {
            return back()->with('error', "Peralatan '{$equipment->nama}' tidak dapat dihapus karena sedang terkait dalam {$activeRentalsCount} transaksi sewa aktif/terjadwal.");
        }

        if ($equipment->gambar && !str_starts_with($equipment->gambar, 'http') && Storage::disk('public')->exists($equipment->gambar)) {
            Storage::disk('public')->delete($equipment->gambar);
        }

        $nama = $equipment->nama;
        $equipment->delete();

        return redirect()->route('admin.equipments.index')
            ->with('success', "Peralatan '{$nama}' berhasil dihapus dari inventaris.");
    }
}

