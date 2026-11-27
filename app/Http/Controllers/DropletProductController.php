<?php

namespace App\Http\Controllers;

use App\Models\DropletProduct;
use App\Models\DropletProductSpec;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DropletProductController extends Controller
{
    /**
     * Public Storefront API: List Droplet products with category filter
     */
    public function index(Request $request)
    {
        $query = DropletProduct::with(['images', 'specs']);

        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_info', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->orderBy('id', 'desc')->get(),
        ]);
    }

    /**
     * Public Storefront API: Single Droplet product details by slug
     */
    public function show($slug)
    {
        $product = DropletProduct::with(['images', 'specs'])->where('slug', $slug)->firstOrFail();
        return response()->json(['status' => 'success', 'data' => $product]);
    }

    /**
     * Admin CMS API: List all Droplet products
     */
    public function adminIndex(Request $request)
    {
        $query = DropletProduct::with(['images', 'specs']);

        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_info', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->orderBy('id', 'desc')->get(),
        ]);
    }

    /**
     * Admin CMS API: Create Droplet product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'category' => 'required|in:Books,Frames,Gifts',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string',
            'short_info' => 'nullable|string',
            'description' => 'nullable|string',
            'is_featured' => 'boolean',
            'stock_quantity' => 'nullable|integer|min:0',
            'specs' => 'nullable|array',
            'specs.*.label' => 'required_with:specs|string',
            'specs.*.value' => 'required_with:specs|string',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/droplet', $fileName, 'public');
            $validated['image'] = asset('storage/' . $path);
        }

        if (empty($validated['image'])) {
            $validated['image'] = 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=800&q=80';
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $specs = $request->input('specs', []);
        unset($validated['specs']);

        $product = DropletProduct::create($validated);

        if (!empty($specs) && is_array($specs)) {
            foreach ($specs as $spec) {
                if (!empty($spec['label']) && !empty($spec['value'])) {
                    DropletProductSpec::create([
                        'droplet_product_id' => $product->id,
                        'label' => $spec['label'],
                        'value' => $spec['value'],
                    ]);
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Droplet product created successfully',
            'data' => $product->load(['images', 'specs']),
        ], 201);
    }

    /**
     * Admin CMS API: Update Droplet product
     */
    public function update(Request $request, $id)
    {
        $product = DropletProduct::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/droplet', $fileName, 'public');
            $data['image'] = asset('storage/' . $path);
        }

        $specs = $request->input('specs', null);
        unset($data['specs']);

        $product->update($data);

        if (is_array($specs)) {
            DropletProductSpec::where('droplet_product_id', $product->id)->delete();
            foreach ($specs as $spec) {
                if (!empty($spec['label']) && !empty($spec['value'])) {
                    DropletProductSpec::create([
                        'droplet_product_id' => $product->id,
                        'label' => $spec['label'],
                        'value' => $spec['value'],
                    ]);
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Droplet product updated successfully',
            'data' => $product->load(['images', 'specs']),
        ]);
    }

    /**
     * Admin CMS API: Delete Droplet product
     */
    public function destroy($id)
    {
        $product = DropletProduct::findOrFail($id);
        $product->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Droplet product deleted successfully',
        ]);
    }
}
