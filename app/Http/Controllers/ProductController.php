<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index()  {
        Log::info('➡️ Visiting Product List (Index)');

        $products = Product::orderBy('id', 'desc')->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        Log::info('➡️ Visiting Create Form');
        return view('products.create');
    }

    public function store(Request $request) {
        Log::info('💾 Attempting to Store Product', $request->all());
        $cost = str_replace(',', '.', str_replace('.', '', $request->standard_cost));
        $price = str_replace(',', '.', str_replace('.', '', $request->list_price));

        $request->merge([
            'standard_cost' => $cost,
            'list_price'    => $price,
        ]);

        $request->validate([
            'product_code' => 'required|unique:products,product_code',
            'product_name' => 'required',
            'list_price'   => 'required|numeric',
            'category'     => 'required'
        ]);

        Product::create($request->all());

        Log::info('✅ Product Created Successfully', ['id' => $request->id]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }


    public function edit($id)
    {
        Log::info('✏️ Visiting Edit Form for ID: ' . $id);
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {

        Log::info('💾 Attempting Update for ID: ' . $id, $request->all());
        $cost = str_replace(',', '.', str_replace('.', '', $request->standard_cost));
        $price = str_replace(',', '.', str_replace('.', '', $request->list_price));

        $discontinued = $request->has('discontinued') ? 1 : 0;

        $request->merge([
            'standard_cost' => $cost,
            'list_price'    => $price,
            'discontinued'  => $discontinued
        ]);

        $request->validate([
            'product_code' => 'required',
            'product_name' => 'required',
            'list_price'   => 'required|numeric',
        ]);


        $product = Product::findOrFail($id);
        $product->update($request->all());

        Log::info('✅ Product Updated Successfully');
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
    }

    public function export(){
        return Excel::download(new ProductsExport, 'data-produk-northwind.xlsx');
    }

    public function show($id)
    {
        Log::info('🔍 Visiting Product Detail for ID: ' . $id);

        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function destroy($id)
    {
        Log::warning('⚠️ Attempting Delete for ID: ' . $id);
        try {
            $product = Product::findOrFail($id);
            $product->delete();

            Log::info('🗑️ Product Deleted Successfully');
            return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('❌ Delete Failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Gagal menghapus! Produk ini mungkin dipakai di transaksi lain.']);
        }
    }
}
