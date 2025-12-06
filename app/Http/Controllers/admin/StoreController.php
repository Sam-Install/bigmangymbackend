<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::all();
        return response()->json($stores);
    }

    public function show($id)
    {
        $store = Store::find($id);
        if (! $store) {
            return response()->json(['message' => 'Store item not found'], 404);
        }
        return response()->json($store);
    }

    public function store(Request $request)
    {
        // Validate inputs, require image to be a valid image file
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required',              // require price
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $path = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $path = 'uploads/' . $filename;
        }

        $store = Store::create([
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'price'       => $request->input('price'),
            'image'       => $path,
        ]);

        return response()->json([
            'status'     => true,
            'store'      => $store,
            'image_url'  => $path ? url($path) : null,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $store = Store::find($id);
        if (! $store) {
            return response()->json(['message' => 'Store item not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = [
            'title'       => $request->input('title', $store->title),
            'description' => $request->input('description', $store->description),
            'price'       => $request->input('price', $store->price),
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = 'uploads/' . $filename;
        }

        $store->update($data);

        return response()->json([
            'status'     => true,
            'store'      => $store,
            'image_url'  => $store->image ? url($store->image) : null,
        ]);
    }

    public function destroy($id)
    {
        $store = Store::find($id);
        if (! $store) {
            return response()->json(['message' => 'Store item not found'], 404);
        }
        $store->delete();
        return response()->json(['status' => true, 'message' => 'Deleted']);
    }
}
