<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::orderBy('nama_wilayah')->get();
        return view('admin.regions.index', compact('regions'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_wilayah' => 'required|string|max:100|unique:regions,nama_wilayah']);

        $region = Region::create(['nama_wilayah' => $request->nama_wilayah]);

        // Otomatis buatkan entri harga awal (0) untuk semua produk yang sudah ada
        foreach (Product::all() as $product) {
            ProductPrice::firstOrCreate(
                ['product_id' => $product->id, 'region_id' => $region->id],
                ['harga' => 0]
            );
        }

        return back()->with('success', 'Wilayah baru berhasil ditambahkan! Silakan atur tarif paket untuk wilayah ini di menu Produk.');
    }

    public function update(Request $request, Region $region)
    {
        $request->validate(['nama_wilayah' => 'required|string|max:100|unique:regions,nama_wilayah,' . $region->id]);
        $region->update(['nama_wilayah' => $request->nama_wilayah]);
        return back()->with('success', 'Nama wilayah berhasil diperbarui!');
    }

    public function destroy(Region $region)
    {
        $region->delete();
        return back()->with('success', 'Wilayah berhasil dihapus!');
    }
}
