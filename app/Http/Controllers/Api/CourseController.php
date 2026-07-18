<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Specialization;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $courses = Course::with('category')->where('is_published', true)->latest()->get();
        $courses->transform(function ($course) {
            if ($course->image && file_exists(public_path('uploads/courses/' . $course->image))) {
                $course->image_url = asset('uploads/courses/' . $course->image);
            } else {
                $course->image_url = asset('assets/images/course-placholder/default.png');
            }
            return $course;
        });

        return $this->success($courses, 'Courses fetched successfully');
    }


    public function show($idOrSlug)
    {
        $course = Course::with('category')
            ->where('is_published', true)
            ->where(function ($query) use ($idOrSlug) {
                $query->where('id', $idOrSlug)->orWhere('slug', $idOrSlug);
            })->first();
        if (!$course) {
            return $this->error('Course not found', 404);
        }
        if ($course->image && file_exists(public_path('uploads/courses/' . $course->image))) {
            $course->image_url = asset('uploads/courses/' . $course->image);
        } else {
            $course->image_url = asset('assets/images/course-placholder/default.png');
        }

        return $this->success($course, 'Course details fetched successfully');
    }

    public function specializatioList()
    {
        $courses = Specialization::latest()->paginate(10)->through(function ($course) {
                $imagePath = public_path('uploads/specializations/' . $course->image);
                $course->image_url = (!empty($course->image) && file_exists($imagePath))
                    ? asset('uploads/specializations/' . $course->image)
                    : asset('assets/images/specialization-placeholder/default.png');
                return $course;
            });

        return $this->success($courses, 'Specializations fetched successfully');
    }
}