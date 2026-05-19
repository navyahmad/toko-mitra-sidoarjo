<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Daftar produk
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    // Tambah produk
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    // Simpan produk
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $validated['image'] = $this->handleImageUpload($request);
        $validated['slug']  = Str::slug($validated['name']) . '-' . Str::random(5);

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk '{$validated['name']}' berhasil ditambahkan.");
    }

    // Edit produk
    public function edit(int $id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Update produk
    public function update(Request $request, int $id)
    {
        $product   = Product::findOrFail($id);
        $validated = $this->validateProduct($request, $id);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $this->handleImageUpload($request);
        } else {
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk '{$product->name}' berhasil diperbarui.");
    }

    // Hapus produk
    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk berhasil dihapus.");
    }

    // Validasi produk
    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'                  => ['required', 'string', 'max:200'],
            'category_id'           => ['required', 'integer', 'exists:categories,id'],
            'description'           => ['required', 'string', 'max:3000'],
            'price'                 => ['required', 'numeric', 'min:0'],
            'stock'                 => ['required', 'integer', 'min:0'],
            'weight_gram'           => ['required', 'integer', 'min:1'],
            'is_active'             => ['nullable', 'boolean'],
            'is_best_seller'        => ['nullable', 'boolean'],
            'image'                 => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'serving_size'          => ['required', 'integer', 'min:1', 'max:100'],
            'taste_profile'         => ['required', 'in:gurih,manis,pedas,campuran'],
            'sugar_level'           => ['required', 'in:rendah,sedang,tinggi'],
            'salt_level'            => ['required', 'in:rendah,sedang,tinggi'],
            'contains_seafood'      => ['nullable', 'boolean'],
            'contains_fish'         => ['nullable', 'boolean'],
            'shelf_life_days'       => ['required', 'integer', 'min:1'],
            'profit_margin'         => ['required', 'numeric', 'min:0', 'max:100'],
            'production_difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'is_stock_surplus'      => ['nullable', 'boolean'],
            'is_material_expensive' => ['nullable', 'boolean'],
            'taste_level'           => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);
    }

    // Upload gambar
    private function handleImageUpload(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');

        $finfo    = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($file->getRealPath());
        $allowed  = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($realMime, $allowed)) {
            abort(422, 'File yang diupload bukan gambar yang valid. Upload dibatalkan.');
        }

        $extension = $file->extension();
        $filename  = 'products/' . Str::uuid() . '.' . $extension;

        $file->storeAs('', $filename, 'public');

        return $filename;
    }
}
