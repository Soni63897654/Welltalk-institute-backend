<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransformationStage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class TransformationStageController extends Controller
{
    public function index()
    {
        return view('Admin.transformation.index');
    }

    public function fetch(Request $request)
    {
        $query = TransformationStage::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('slug', 'LIKE', "%{$search}%");
            });
        }

        $stages = $query->orderBy('sort_order', 'asc')->paginate(10);

        return response()->json($stages);
    }

    // Changed from uploadVideo to uploadImage
    private function uploadImage($file)
    {
        $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/transformation'), $imageName);

        return $imageName;
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'icon_class'  => 'nullable|string|max:100',
            'video_url'   => 'nullable|url|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // 5 MB max for images
            'description' => 'nullable',
            'sort_order'  => 'nullable|integer',
            'status'      => 'required|in:0,1',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = $this->uploadImage($request->file('image'));
        }

        $slug = Str::slug($request->title);
        $count = TransformationStage::where('slug', 'LIKE', $slug . '%')->count();

        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        TransformationStage::create([
            'title'       => $request->title,
            'slug'        => $slug,
            'icon_class'  => $request->icon_class,
            'video_url'   => $request->video_url,
            'image'       => $imageName,
            'description' => $request->description,
            'sort_order'  => $request->sort_order ?? 0,
            'status'      => $request->status,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Transformation stage created successfully.'
        ]);
    }

    public function edit(Request $request)
    {
        $stage = TransformationStage::findOrFail($request->id);
        return response()->json($stage);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'          => 'required|exists:transformation_stages,id',
            'title'       => 'required|max:255',
            'icon_class'  => 'nullable|string|max:100',
            'video_url'   => 'nullable|url|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'description' => 'nullable',
            'sort_order'  => 'nullable|integer',
            'status'      => 'required|in:0,1',
        ]);

        $stage = TransformationStage::findOrFail($request->id);
        $imageName = $stage->image;

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($imageName && File::exists(public_path('uploads/transformation/' . $imageName))) {
                File::delete(public_path('uploads/transformation/' . $imageName));
            }
            // Upload new image
            $imageName = $this->uploadImage($request->file('image'));
        }

        // Only update slug if title changed
        $slug = $stage->slug;
        if ($stage->title !== $request->title) {
            $slug = Str::slug($request->title);
            $count = TransformationStage::where('slug', 'LIKE', $slug . '%')->where('id', '!=', $stage->id)->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
        }

        $stage->update([
            'title'       => $request->title,
            'slug'        => $slug,
            'icon_class'  => $request->icon_class,
            'video_url'   => $request->video_url,
            'image'       => $imageName,
            'description' => $request->description,
            'sort_order'  => $request->sort_order ?? 0,
            'status'      => $request->status,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Transformation stage updated successfully.'
        ]);
    }

    public function destroy(Request $request)
    {
        $stage = TransformationStage::findOrFail($request->id);

        if ($stage->image && File::exists(public_path('uploads/transformation/' . $stage->image))) {
            File::delete(public_path('uploads/transformation/' . $stage->image));
        }

        $stage->delete();

        return response()->json([
            'status' => true,
            'message' => 'Transformation stage deleted successfully.'
        ]);
    }
}