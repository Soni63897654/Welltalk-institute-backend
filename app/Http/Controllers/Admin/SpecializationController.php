<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SpecializationController extends Controller
{
    public function index()
    {
        return view('Admin.specialization.index');
    }

    public function fetchSpecialization(Request $request)
    {
        $query = Specialization::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('slug', 'LIKE', "%{$search}%");
            });
        }

        $specializations = $query->latest()->paginate(10);

        $specializations->getCollection()->transform(function ($spec) {

            if (!empty($spec->image) && file_exists(public_path('uploads/specializations/' . $spec->image))) {

                $spec->image_url = asset('uploads/specializations/' . $spec->image);

            } else {

                // Default Placeholder Image
                $spec->image_url = asset('assets/images/specialization-placeholder/default.png');
            }

            return $spec;
        });

        return response()->json($specializations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'icon_class'  => 'required|max:100',
            'description' => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg', // 2MB Max
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/specializations'), $imageName);
        }

        Specialization::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'icon_class'  => $request->icon_class,
            'description' => $request->description,
            'image'       => $imageName,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Core Module created successfully.'
        ]);
    }

    public function edit(Request $request)
    {
        $specialization = Specialization::findOrFail($request->id);
        return response()->json($specialization);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'          => 'required|exists:specializations,id',
            'title'       => 'required|max:255',
            'icon_class'  => 'required|max:100',
            'description' => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg',
        ]);

        $specialization = Specialization::findOrFail($request->id);
        $imageName = $specialization->image;

        if ($request->hasFile('image')) {
            if ($imageName && file_exists(public_path('uploads/specializations/' . $imageName))) {
                @unlink(public_path('uploads/specializations/' . $imageName));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/specializations'), $imageName);
        }

        $specialization->update([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'icon_class'  => $request->icon_class,
            'description' => $request->description,
            'image'       => $imageName,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Core Module updated successfully.'
        ]);
    }

    public function destroy(Request $request)
    {
        $specialization = Specialization::findOrFail($request->id);
    
        if ($specialization->image && file_exists(public_path('uploads/specializations/' . $specialization->image))) {
            @unlink(public_path('uploads/specializations/' . $specialization->image));
        }

        $specialization->delete();

        return response()->json([
            'status' => true,
            'message' => 'Core Module deleted successfully.'
        ]);
    }
}