<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;

class StudentController extends Controller
{
    // PAGE
    public function index()
    {
        $users = User::where('role_id', 3)->get(); // assume 3 = student
        return view('Admin.students.index', compact('users'));
    }

    // FETCH
    public function fetch()
    {
        $students = Student::with('user')->latest()->get();

        return response()->json([
            'data' => $students
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
        ]);
        $exists = Student::where('user_id', $request->user_id)->first();
        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'This user is already registered as a student.'
            ], 422);
        }
        Student::create([
            'user_id' => $request->user_id,
            'phone' => $request->phone,
            'city' => $request->city,
            'state' => $request->state,
            'address' => $request->address,
            'status' => 0
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Student created successfully'
        ]);
    }

    // EDIT
    public function edit(Request $request)
    {
        return response()->json([
            'data' => Student::find($request->id)
        ]);
    }

    // UPDATE
    public function update(Request $request)
    {
        $student = Student::find($request->id);

        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found'
            ], 404);
        }

        $student->update([
            'phone' => $request->phone,
            'city' => $request->city,
            'state' => $request->state,
            'address' => $request->address
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Student updated successfully'
        ]);
    }

    // DELETE (IMPORTANT: BOTH TABLE SAFE)
    public function destroy(Request $request)
    {
        Student::find($request->id)?->delete();

        return response()->json([
            'status' => true,
            'message' => 'Student deleted successfully'
        ]);
    }

    // STATUS
    public function changeStatus(Request $request)
    {
        $student = Student::find($request->id);
        $student->status = $request->status;
        $student->save();

        return response()->json([
            'status' => true,
            'message' => 'Status updated'
        ]);
    }
}
