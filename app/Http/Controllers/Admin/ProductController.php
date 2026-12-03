<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::with('sizes')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $photo = $request->file('photo')?->store('products', 'public');

        DB::transaction(function () use ($data, $photo) {
            $product = Product::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'status' => $data['status'],
                'photo' => $photo,
            ]);

            $product->sizes()->createMany($data['sizes']);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', ['product' => $product->load('sizes')]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $oldPhoto = $product->photo;
        $newPhoto = $request->file('photo')?->store('products', 'public');

        DB::transaction(function () use ($product, $data, $newPhoto) {
            $product->update([
                'name' => $data['name'],
                'description' => $data['description'],
                'status' => $data['status'],
                'photo' => $newPhoto ?? $product->photo,
            ]);

            $product->sizes()->delete();
            $product->sizes()->createMany($data['sizes']);
        });

        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil disimpan');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'max:255'],
            'description' => ['required'],
            'status' => ['required', 'in:tersedia,habis'],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sizes' => ['required', 'array'],
            'sizes.*.size' => ['required', 'max:255'],
            'sizes.*.sale_type' => ['required', 'in:eceran,kiloan'],
            'sizes.*.price' => ['required', 'integer', 'between:0,99999999'],
        ], [
            'name.required' => 'Nama produk wajib diisi',
            'name.max' => 'Nama produk maksimal 255 karakter',
            'description.required' => 'Deskripsi wajib diisi',
            'photo.mimes' => 'Foto harus berformat JPG, PNG, atau WebP',
            'photo.max' => 'Foto maksimal 2 MB',
            'photo.uploaded' => 'Foto gagal diunggah, coba foto yang lebih kecil',
            'sizes.required' => 'Isi minimal satu ukuran dan harga',
            'sizes.*.size.required' => 'Ukuran wajib diisi',
            'sizes.*.size.max' => 'Ukuran maksimal 255 karakter',
            'sizes.*.price.required' => 'Harga wajib diisi',
            'sizes.*.price.integer' => 'Harga tidak valid',
            'sizes.*.price.between' => 'Harga tidak valid',
        ]);
    }
}
