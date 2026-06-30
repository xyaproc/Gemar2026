<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    

    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable',
            'price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('products', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        // Generate WA Link
        $waNum = Setting::get('whatsapp_number', '+6282112345678');
        $template = Setting::get('whatsapp_text_template', 'Halo GEMAR, saya tertarik dengan produk UMKM "{product_name}" yang dijual seharga {product_price}. Bagaimana cara pemesanannya?');
        
        $priceFormatted = 'Rp ' . number_format($request->price, 0, ',', '.');
        $waMsg = str_replace(['{product_name}', '{product_price}'], [$request->name, $priceFormatted], $template);
        $waLink = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $waNum) . '?text=' . urlencode($waMsg);

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'description' => $request->description,
            'photo' => $photoPath,
            'price' => $request->price,
            'whatsapp_link' => $waLink,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk UMKM berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        $photoPath = $product->photo;
        if ($request->hasFile('photo')) {
            $photoPath = '/storage/' . $request->file('photo')->store('products', 'public');
        } elseif ($request->photo_url) {
            $photoPath = $request->photo_url;
        }

        // Regenerate WA Link
        $waNum = Setting::get('whatsapp_number', '+6282112345678');
        $template = Setting::get('whatsapp_text_template', 'Halo GEMAR, saya tertarik dengan produk UMKM "{product_name}" yang dijual seharga {product_price}. Bagaimana cara pemesanannya?');
        
        $priceFormatted = 'Rp ' . number_format($request->price, 0, ',', '.');
        $waMsg = str_replace(['{product_name}', '{product_price}'], [$request->name, $priceFormatted], $template);
        $waLink = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $waNum) . '?text=' . urlencode($waMsg);

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $product->id,
            'description' => $request->description,
            'photo' => $photoPath,
            'price' => $request->price,
            'whatsapp_link' => $waLink,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk UMKM berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk UMKM berhasil dihapus.');
    }
}
