<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::latest()->paginate(10);

        return response()->json($vendors);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'website' => 'nullable|url'
        ]);

        $vendor = Vendor::create([
            'name' => $request->name,
            'website' => $request->website,
            'status' => true
        ]);

        return response()->json([
            'message' => 'Vendor created',
            'vendor' => $vendor
        ]);
    }

    public function show(string $id)
    {
        $vendor = Vendor::findOrFail($id);

        return response()->json($vendor);
    }

    public function update(Request $request, string $id)
    {
        $vendor = Vendor::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'website' => 'nullable|url',
            'status' => 'required|boolean'
        ]);

        $vendor->update($request->all());

        return response()->json([
            'message' => 'Vendor updated',
            'vendor' => $vendor
        ]);
    }

    public function destroy(string $id)
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->delete();

        return response()->json([
            'message' => 'Vendor deleted'
        ]);
    }
}