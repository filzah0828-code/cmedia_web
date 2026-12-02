<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Region;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil seluruh wilayah & kategori langsung dari database (yang dikelola Admin)
        $regions    = Region::orderBy('nama_wilayah')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        // Wilayah tidak dipilih otomatis; menunggu pengunjung memilih wilayahnya
        $selectedRegion   = $request->get('wilayah');
        $selectedCategory = $request->get('kategori', 0);

        $activeRegion = null;
        $products     = collect();

        if ($selectedRegion) {
            $activeRegion = $regions->firstWhere('id', $selectedRegion);

            if ($activeRegion) {
                $query = Product::with(['category', 'prices' => function ($q) use ($selectedRegion) {
                    $q->where('region_id', $selectedRegion);
                }])->whereHas('prices', function ($q) use ($selectedRegion) {
                    // Hanya tampilkan paket yang memiliki harga > 0 di wilayah tersebut
                    $q->where('region_id', $selectedRegion)->where('harga', '>', 0);
                });

                if ($selectedCategory > 0) {
                    $query->where('category_id', $selectedCategory);
                }

                $products = $query->orderBy('id')->get();
            }
        }

        return view('catalog.index', compact(
            'regions',
            'categories',
            'products',
            'selectedRegion',
            'selectedCategory',
            'activeRegion'
        ));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'product_id'        => 'required|exists:products,id',
            'region_id'         => 'required|exists:regions,id',
            'nama_pelanggan'    => 'required|string|max:100',
            'no_wa'             => 'required|string|max:25',
            'alamat_pemasangan' => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();

        Registration::create($validated);

        return redirect()->route('catalog.history')
            ->with('success', 'Pengajuan pemasangan berhasil dikirim! Tim Antique Network akan segera menghubungi Anda.');
    }

    public function history()
    {
        $registrations = Registration::with(['product', 'region'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('catalog.history', compact('registrations'));
    }
}
