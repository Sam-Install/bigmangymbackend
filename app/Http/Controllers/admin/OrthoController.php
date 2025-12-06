<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Ortho;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrthoController extends Controller
{
    public function index()
    {
        $orthos = Ortho::all();
        return response()->json($orthos);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpeg,jpg,png,gif|max:5120',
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
            // generate unique filename
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            // move to public/uploads
            $file->move(public_path('uploads'), $filename);
            $path = 'uploads/' . $filename;
        }

        $ortho = Ortho::create([
            'title'       => $request->input('title'),
            'description' => $request->input('description'),
            'image'       => $path,
        ]);

        return response()->json([
            'status'    => true,
            'ortho'     => $ortho,
            'image_url' => $path ? url($path) : null,
        ], 201);
    }

    public function show($id)
    {
        $ortho = Ortho::find($id);
        if (! $ortho) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }
        return response()->json($ortho);
    }

    public function update(Request $request, $id)
    {
        $ortho = Ortho::find($id);
        if (! $ortho) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = [
            'title'       => $request->input('title', $ortho->title),
            'description' => $request->input('description', $ortho->description),
        ];

        if ($request->hasFile('image')) {
            // (Optional) delete old image if exists
            if ($ortho->image) {
                $old = public_path($ortho->image);
                if (file_exists($old)) {
                    @unlink($old);
                }
            }

            $file = $request->file('image');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = 'uploads/' . $filename;
        }

        $ortho->update($data);

        return response()->json([
            'status'    => true,
            'ortho'     => $ortho,
            'image_url' => $ortho->image ? url($ortho->image) : null,
        ]);
    }

    public function destroy($id)
    {
        $ortho = Ortho::find($id);
        if (! $ortho) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }

        if ($ortho->image) {
            $file = public_path($ortho->image);
            if (file_exists($file)) {
                @unlink($file);
            }
        }

        $ortho->delete();

        return response()->json(['status' => true, 'message' => 'Deleted']);
    }
}
