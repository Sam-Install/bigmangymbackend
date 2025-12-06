<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Nutrition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class NutritionController extends Controller
{
    public function index()
    {
        $nutritions = Nutrition::all();
        return response()->json($nutritions);
    }

  public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'image'       => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $path = null;

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = \Illuminate\Support\Str::random(20) . '.' . $file->getClientOriginalExtension();

        // move to public/uploads
        $file->move(public_path('uploads'), $filename);
        $path = 'uploads/' . $filename;
    }

    $nutrition = Nutrition::create([
        'title'       => $request->input('title'),
        'description' => $request->input('description'),
        'image'       => $path,
    ]);

    return response()->json([
        'status'    => true,
        'nutrition' => $nutrition,
        'image_url' => $path ? url($path) : null,
    ], 201);
}


    public function show($id)
    {
        $nutrition = Nutrition::find($id);
        if (! $nutrition) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }
        return response()->json($nutrition);
    }

    public function update(Request $request, $id)
    {
        $nutrition = Nutrition::find($id);
        if (! $nutrition) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = [
            'title'       => $request->input('title', $nutrition->title),
            'description' => $request->input('description', $nutrition->description),
        ];

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($nutrition->image) {
                Storage::disk('public')->delete($nutrition->image);
            }
            // store new image
            $path = $request->file('image')->store('uploads', 'public');
            $data['image'] = $path;
        }

        $nutrition->update($data);

        return response()->json([
            'status'    => true,
            'nutrition' => $nutrition,
            'image_url' => $nutrition->image ? asset('storage/' . $nutrition->image) : null
        ]);
    }

    public function destroy($id)
    {
        $nutrition = Nutrition::find($id);
        if (! $nutrition) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }

        if ($nutrition->image) {
            Storage::disk('public')->delete($nutrition->image);
        }
        $nutrition->delete();

        return response()->json(['status' => true, 'message' => 'Deleted']);
    }
}
