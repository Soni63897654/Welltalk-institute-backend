<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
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
}