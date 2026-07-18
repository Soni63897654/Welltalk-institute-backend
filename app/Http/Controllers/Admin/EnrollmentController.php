<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    public function index()
    {
        return view('Admin.enrollments.index');
    }

    public function fetch()
    {
        $data = Enrollment::with(['student.user','course'])
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        // ❌ duplicate check FIX
        $exists = Enrollment::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->first();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Student already enrolled in this course'
            ]);
        }

        $enroll = Enrollment::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'status' => 'enrolled',
            'enrolled_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Enrollment created successfully',
            'data' => $enroll
        ]);
    }
    public function edit(Request $request)
    {
        $enroll = Enrollment::with('student.user','course')
            ->find($request->id);

        if (!$enroll) {
            return response()->json([
                'status' => false,
                'message' => 'Not found'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => $enroll
        ]);
    }
    public function update(Request $request)
    {
        $enroll = Enrollment::find($request->id);
        if (!$enroll) {
            return response()->json([
                'status' => false,
                'message' => 'Enrollment not found'
            ]);
        }
        $exists = Enrollment::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->where('id', '!=', $request->id)
            ->first();
        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Student already enrolled in this course'
            ]);
        }
        $enroll->update([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'status' => $request->status ?? $enroll->status
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Enrollment updated successfully',
            'data' => $enroll
        ]);
    }
    public function changeStatus(Request $request)
    {
        $enroll = Enrollment::find($request->id);

        if (!$enroll) {
            return response()->json([
                'status' => false,
                'message' => 'Enrollment not found'
            ]);
        }

        if (!$request->has('status')) {
            return response()->json([
                'status' => false,
                'message' => 'Status is required'
            ]);
        }

        $enroll->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully'
        ]);
    }

    public function destroy(Request $request)
    {
        $enroll = Enrollment::find($request->id);

        if (!$enroll) {
            return response()->json([
                'status' => false,
                'message' => 'Enrollment not found'
            ]);
        }

        $enroll->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}