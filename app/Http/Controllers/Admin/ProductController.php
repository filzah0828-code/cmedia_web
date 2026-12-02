<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id')->get();
        $regions    = Region::orderBy('id')->get();

        $query = Product::with(['category', 'prices']);

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        $products = $query->orderBy('id', 'desc')->get();

        return view('admin.products.index', compact('products', 'categories', 'regions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|string|max:150',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga'       => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $gambarPath = $request->file('gambar')->store('produk', 'public');
            }

            $product = Product::create([
                'category_id' => $request->category_id,
                'nama_produk' => $request->nama_produk,
                'deskripsi'   => $request->deskripsi,
                'gambar'      => $gambarPath,
            ]);

            foreach ($request->harga as $regionId => $nominal) {
                ProductPrice::create([
                    'product_id' => $product->id,
                    'region_id'  => $regionId,
                    'harga'      => $nominal ?: 0,
                ]);
            }
        });

        return back()->with('success', 'Paket produk berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|string|max:150',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga'       => 'required|array',
        ]);

        DB::transaction(function () use ($request, $product) {
            $data = [
                'category_id' => $request->category_id,
                'nama_produk' => $request->nama_produk,
                'deskripsi'   => $request->deskripsi,
            ];

            if ($request->hasFile('gambar')) {
                if ($product->gambar) {
                    Storage::disk('public')->delete($product->gambar);
                }
                $data['gambar'] = $request->file('gambar')->store('produk', 'public');
            }

            $product->update($data);

            foreach ($request->harga as $regionId => $nominal) {
                ProductPrice::updateOrCreate(
                    ['product_id' => $product->id, 'region_id' => $regionId],
                    ['harga' => $nominal ?: 0]
                );
            }
        });

        return back()->with('success', 'Paket produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }
        $product->delete();

        return back()->with('success', 'Paket produk berhasil dihapus!');
    }
}
