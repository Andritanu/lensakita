<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the customer equipment catalog with Meraki UI grid cards,
     * search filtering, category filtering, and real-time date availability checking.
     */
    public function index(Request $request): View
    {
        // Only equipments flagged with tampilDiKatalog = true (PRD Section 5)
        $query = Equipment::with('category')->where('tampilDiKatalog', true);

        // Keyword filter
        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $equipments = $query->orderBy('nama')->get();

        // Date availability check
        $startDate = $request->input('tanggal_mulai');
        $endDate = $request->input('tanggal_selesai');
        $dateCheckActive = false;
        $dateError = null;

        if ($startDate || $endDate) {
            if (! $startDate || ! $endDate) {
                $dateError = 'Mohon isi kedua tanggal (Tanggal Mulai dan Tanggal Selesai) untuk memeriksa ketersediaan.';
            } else {
                try {
                    $startCarbon = Carbon::parse($startDate);
                    $endCarbon = Carbon::parse($endDate);

                    if ($endCarbon->lt($startCarbon)) {
                        $dateError = 'Tanggal Selesai tidak boleh lebih awal dari Tanggal Mulai.';
                    } else {
                        $dateCheckActive = true;
                    }
                } catch (\Exception $e) {
                    $dateError = 'Format tanggal tidak valid.';
                }
            }
        }

        // Annotate each equipment with dynamic availability data
        $equipments = $equipments->map(function ($item) use ($dateCheckActive, $startDate, $endDate) {
            if ($dateCheckActive) {
                $available = $item->getAvailableStock($startDate, $endDate);
                $booked = $item->getBookedStock($startDate, $endDate);
                $item->dynamic_available_stock = $available;
                $item->dynamic_booked_stock = $booked;
                $item->is_available_for_dates = $available > 0;
            } else {
                $item->dynamic_available_stock = $item->stok;
                $item->dynamic_booked_stock = 0;
                $item->is_available_for_dates = $item->stok > 0;
            }

            return $item;
        });

        // Optional filter: only show available items on selected dates
        if ($request->boolean('hanya_tersedia') && $dateCheckActive) {
            $equipments = $equipments->filter(fn ($item) => $item->is_available_for_dates);
        }

        $categories = Category::orderBy('namaKategori')->get();

        return view('katalog.index', compact(
            'equipments',
            'categories',
            'dateCheckActive',
            'dateError',
            'startDate',
            'endDate'
        ));
    }
}

