<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule; 
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Exception;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        // ✅ PERUBAHAN: Menggunakan get() untuk mengambil SEMUA produk tanpa batasan pagination
        $products = Product::with('category')->get(); 
        
        // Catatan: ProductResource::collection() akan tetap berfungsi untuk array biasa
        return ProductResource::collection($products);
    }

    // POST /api/products (STORE)
    public function store(Request $request) 
    { 
        DB::beginTransaction();
        $path = null;

        try {
            // 1. Validasi
            $validated = $request->validate([ 
                'name' => ['required', 'string', 'max:150', Rule::unique('products', 'name')], 
                'description' => 'nullable|string', 
                'category_id' => 'required|exists:categories,category_id', 
                'price' => 'required|numeric', 
                'stock' => 'required|integer', 
                'img' => 'required|image|mimes:jpg,jpeg,png|max:2048', 
            ]); 
            
            $productData = $validated;

            // 2. Upload Gambar
            if ($request->hasFile('img')) { 
                $path = $request->file('img')->store('products', 'public'); 
                $productData['img'] = Storage::url($path); 
            } 
            
            // 3. Simpan Produk (Slug dibuat oleh Mutator setNameAttribute)
            $product = Product::create($productData); 

            DB::commit();

            return new ProductResource($product); 
            
        } catch (ValidationException $e) {
            DB::rollBack();
            if (isset($path)) { Storage::disk('public')->delete($path); }
            return response()->json(['message' => 'Validasi gagal.', 'errors' => $e->errors()], 422);

        } catch (Exception $e) { 
            DB::rollBack();
            if (isset($path)) { Storage::disk('public')->delete($path); }
            error_log('Product Store Fatal Failed: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString()); 
            
            return response()->json(['message' => 'Gagal menyimpan produk.'], 500); 
        }
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return new ProductResource($product);
    }

    // PUT/PATCH /api/products/{id}
    public function update(Request $request, Product $product)
    {
        try {
            // 1. Validasi
            $validatedData = $request->validate([
                'name' => ['sometimes', 'required', 'string', 'max:150', Rule::unique('products', 'name')->ignore($product->product_id, 'product_id')], 
                'description' => 'nullable|string',
                'category_id' => 'sometimes|required|exists:categories,category_id',
                'price' => 'sometimes|required|numeric',
                'stock' => 'sometimes|required|integer',
                'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 
            ]);

            $updateData = $validatedData;
            
            // 2. Penanganan Gambar
            if ($request->hasFile('img')) {
                // Hapus gambar lama jika ada
                if ($product->img) { Storage::delete(str_replace('/storage/', 'public/', $product->img)); }

                $path = $request->file('img')->store('products', 'public');
                $updateData['img'] = Storage::url($path); 
            } else {
                unset($updateData['img']);
            }
            
            // 3. Lakukan update
            $product->update($updateData);

            // 4. Kembalikan data yang sudah fresh
            return new ProductResource($product->refresh());
            
        } catch (ValidationException $e) {
             return response()->json(['message' => 'Validasi gagal.', 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            error_log('Product Update Failed: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString());
            return response()->json(['message' => 'Gagal mengupdate produk.'], 500);
        }
    }

    // DELETE /api/products/{id}
    public function destroy($id)
    {
        $product = Product::find($id);

        if($product) {
            // Hapus file gambar dari storage saat produk dihapus
            if ($product->img && str_starts_with($product->img, '/storage/')) { 
                Storage::delete(str_replace('/storage/', 'public/', $product->img)); 
            }
            
            $product->delete();
            return response()->json(['message' => 'Product deleted successfully']);
        }

        return response()->json(['message' => 'Product not found'], 404);
    }
}