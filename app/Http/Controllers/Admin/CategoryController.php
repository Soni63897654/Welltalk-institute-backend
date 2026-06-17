<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('Admin.category.index');
    }

    public function fetchCategory(Request $request)
    {
        $query = Category::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('slug', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        $categories = $query->latest()->paginate(5);
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);
        Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Category added successfully.'
        ]);
    }

    public function edit(Request $request)
    {
        $category = Category::findOrFail($request->id);
        return response()->json($category);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'   => 'required',
            'name' => 'required'
        ]);
        $category = Category::findOrFail($request->id);
        $category->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully.'
        ]);
    }

    public function destroy(Request $request)
    {
        Category::findOrFail($request->id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully.'
        ]);
    }
}