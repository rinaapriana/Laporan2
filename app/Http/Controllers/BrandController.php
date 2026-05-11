<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        return response()->json(Brand::all());
    }

    public function store(Request $request)
    {
        $brand = Brand::create($request->all());

        return response()->json($brand, 201);
    }

    public function show(string $id)
    {
        return response()->json(Brand::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $brand = Brand::findOrFail($id);
        $brand->update($request->all());

        return response()->json($brand);
    }

    public function destroy(string $id)
    {
        Brand::destroy($id);

        return response()->json([
            'message' => 'Brand deleted'
        ]);
    }
}