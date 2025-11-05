<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $query = Product::query();
        $query = Product::with('supplier');


        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        // Sorting
        $sortColumn = $request->get('sort_column');
        $sortDirection = $request->get('sort_direction', 'asc');

        $allowedColumns = ['id', 'product_name', 'unit', 'type', 'information', 'qty', 'producer', 'supplier', 'created_at'];

        if ($sortColumn && in_array($sortColumn, $allowedColumns)) {
            if (!in_array($sortDirection, ['asc', 'desc'])) {
                $sortDirection = 'asc';
            }

            // Khusus qty, urut numerik
            if ($sortColumn === 'qty') {
                $query->orderByRaw('CAST(qty AS UNSIGNED) ' . $sortDirection);
            } else {
                $query->orderBy($sortColumn, $sortDirection);
            }
        } else {
            // Default urut berdasarkan id
            $query->orderBy('id', 'asc');
        }

        $data = $query->paginate(6)->appends($request->query());
        // return $data;

        return view('master-data.product-master.index-product', compact('data', 'sortColumn', 'sortDirection',));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view("master-data.product-master.create-product", compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi 
        $validasi_data = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer',
            'producer' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        Product::create($validasi_data);
        return redirect()->back()->with('success', 'Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view("master-data.product-master.detail-product", compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $product = Product::findOrFail($id);
        $suppliers = Supplier::all(); // ambil semua supplier
        return view('master-data.product-master.edit-product', compact('product', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'information' => 'nullable|string',
            'qty' => 'required|string|max:255',
            'producer' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        $product = Product::findOrFail($id);
        $product->update([
            'product_name' => $request->product_name,
            'unit' => $request->unit,
            'type' => $request->type,
            'information' => $request->information,
            'qty' => $request->qty,
            'producer' => $request->producer,
            'supplier_id' => $request->supplier_id,
        ]);

        return redirect()->back()->with('success','Product update successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        


        //menggunakan id
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Product berhasil di hapus');
        }
        return redirect()->back()->with('error', 'Product tidak ditemukan');
    }

    public function exportExcel() {
        return Excel::download(new ProductsExport, 'product.xlsx');
    }

    public function exportPDF() {
        return ProductsExport::exportToPDF();
    }

    public function exportJPG() {
        return ProductsExport::exportToJPG();
    }
}
