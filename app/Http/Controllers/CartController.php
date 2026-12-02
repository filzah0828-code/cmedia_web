<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Region;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['harga'] * $item['qty']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'region_id'  => 'required|exists:regions,id',
        ]);

        $product = Product::with('prices')->findOrFail($request->product_id);
        $region  = Region::findOrFail($request->region_id);

        $priceRow = $product->prices->where('region_id', $region->id)->first();
        $harga    = $priceRow ? $priceRow->harga : 0;

        $cart = session()->get('cart', []);
        $key  = $product->id . '_' . $region->id;

        if (isset($cart[$key])) {
            $cart[$key]['qty']++;
        } else {
            $cart[$key] = [
                'product_id'   => $product->id,
                'region_id'    => $region->id,
                'nama_produk'  => $product->nama_produk,
                'nama_wilayah' => $region->nama_wilayah,
                'harga'        => $harga,
                'qty'          => 1,
            ];
        }

        session()->put('cart', $cart);

        // Tetap stay di halaman katalog agar bisa pilih paket lain dulu
        return back()->with('success', $product->nama_produk . ' ditambahkan ke keranjang! Klik tombol Keranjang untuk checkout.');
    }

    public function remove($key)
    {
        $cart = session()->get('cart', []);
        unset($cart[$key]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'nama_pelanggan'    => 'required|string|max:100',
            'no_wa'             => 'required|string|max:25',
            'alamat_pemasangan' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $total = 0;
        $rincianTeks = "";

        foreach ($cart as $item) {
            $subtotal = $item['harga'] * $item['qty'];
            $total += $subtotal;

            for ($i = 0; $i < $item['qty']; $i++) {
                Registration::create([
                    'user_id'           => Auth::id(),
                    'product_id'        => $item['product_id'],
                    'region_id'         => $item['region_id'],
                    'nama_pelanggan'    => $request->nama_pelanggan,
                    'no_wa'             => $request->no_wa,
                    'alamat_pemasangan' => $request->alamat_pemasangan,
                    'status'            => 'Baru',
                ]);
            }

            $rincianTeks .= "• *{$item['nama_produk']}* ({$item['nama_wilayah']})\n"
                          . "  {$item['qty']}x Rp " . number_format($item['harga'], 0, ',', '.')
                          . " = Rp " . number_format($subtotal, 0, ',', '.') . "\n";
        }

        session()->forget('cart');

        // Nomor WA Center Resmi Antique Network (0852 8055 9996)
        $waAdmin = '6285280559996';

        $pesan = "Halo Admin *Antique Network*, saya ingin konfirmasi pesanan pemasangan:\n\n"
               . "*Data Pelanggan:*\n"
               . "Nama: {$request->nama_pelanggan}\n"
               . "No. WA: {$request->no_wa}\n"
               . "Alamat: {$request->alamat_pemasangan}\n\n"
               . "*Rincian Paket & Biaya:*\n"
               . $rincianTeks . "\n"
               . "*Total Biaya: Rp " . number_format($total, 0, ',', '.') . "*\n\n"
               . "Mohon diproses jadwal pemasangannya. Terima kasih.";

        $waUrl = "https://wa.me/{$waAdmin}?text=" . urlencode($pesan);

        return redirect()->away($waUrl);
    }
}
