<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(): View
    {
        $categories = Category::withCount('equipments')->latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'namaKategori' => ['required', 'string', 'max:100', 'unique:categories,namaKategori'],
        ], [
            'namaKategori.required' => 'Nama kategori wajib diisi.',
            'namaKategori.unique' => 'Nama kategori tersebut sudah ada.',
            'namaKategori.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$validated['namaKategori']}' berhasil ditambahkan.");
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'namaKategori' => ['required', 'string', 'max:100', 'unique:categories,namaKategori,' . $category->idCategory . ',idCategory'],
        ], [
            'namaKategori.required' => 'Nama kategori wajib diisi.',
            'namaKategori.unique' => 'Nama kategori tersebut sudah ada.',
            'namaKategori.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $oldName = $category->namaKategori;
        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$oldName}' berhasil diperbarui menjadi '{$validated['namaKategori']}'.");
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->equipments()->count() > 0) {
            return back()->with('error', "Kategori '{$category->namaKategori}' tidak dapat dihapus karena masih menaungi {$category->equipments()->count()} peralatan.");
        }

        $nama = $category->namaKategori;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$nama}' berhasil dihapus.");
    }
}

