<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name', 'asc')->get();
        return view('Admin.course.index', compact('categories'));
    }

    public function fetchCourse(Request $request)
    {
        $query = Course::with('category');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('instructor_name', 'LIKE', "%{$search}%")
                ->orWhere('slug', 'LIKE', "%{$search}%");
            });
        }
        $courses = $query->latest()->paginate(10);
        $courses->getCollection()->transform(function ($course) {
            if ($course->image && file_exists(public_path('uploads/courses/' . $course->image))) {
                $course->image_url = asset('uploads/courses/' . $course->image);
            } else {
                $course->image_url = asset('assets/images/course-placholder/default.png');
            }
            return $course;
        });

        return response()->json($courses);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'title'           => 'required|max:255',
            'instructor_name' => 'required|max:255',
            'price'           => 'required|numeric|min:0',
            'duration'        => 'required|max:100',
            'is_published'    => 'required|in:0,1',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // 2MB Max Validation
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/courses'), $imageName);
        }

        Course::create([
            'category_id'     => $request->category_id,
            'title'           => $request->title,
            'slug'            => Str::slug($request->title),
            'description'     => $request->description,
            'instructor_name' => $request->instructor_name,
            'price'           => $request->price,
            'duration'        => $request->duration,
            'image'           => $imageName,
            'is_published'    => $request->is_published,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Course created successfully.'
        ]);
    }

    public function edit(Request $request)
    {
        $course = Course::findOrFail($request->id);
        return response()->json($course);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'              => 'required|exists:courses,id',
            'category_id'     => 'required|exists:categories,id',
            'title'           => 'required|max:255',
            'instructor_name' => 'required|max:255',
            'price'           => 'required|numeric|min:0',
            'duration'        => 'required|max:100',
            'is_published'    => 'required|in:0,1',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $course = Course::findOrFail($request->id);
        $imageName = $course->image; 

        if ($request->hasFile('image')) {
            if ($imageName && file_exists(public_path('uploads/courses/' . $imageName))) {
                @unlink(public_path('uploads/courses/' . $imageName));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/courses'), $imageName);
        }

        $course->update([
            'category_id'     => $request->category_id,
            'title'           => $request->title,
            'slug'            => Str::slug($request->title),
            'description'     => $request->description,
            'instructor_name' => $request->instructor_name,
            'price'           => $request->price,
            'duration'        => $request->duration,
            'image'           => $imageName,
            'is_published'    => $request->is_published,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Course updated successfully.'
        ]);
    }

    public function destroy(Request $request)
    {
        $course = Course::findOrFail($request->id);
        if ($course->image && file_exists(public_path('uploads/courses/' . $course->image))) {
            @unlink(public_path('uploads/courses/' . $course->image));
        }

        $course->delete();

        return response()->json([
            'status' => true,
            'message' => 'Course deleted successfully.'
        ]);
    }
}