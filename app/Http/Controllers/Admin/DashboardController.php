<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Region;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk     = Product::count();
        $totalWilayah    = Region::count();
        $totalKategori   = Category::count();
        $totalDaftarBaru = Registration::where('status', 'Baru')->count();
        $recentRegs      = Registration::with(['product', 'region'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalWilayah',
            'totalKategori',
            'totalDaftarBaru',
            'recentRegs'
        ));
    }
}
