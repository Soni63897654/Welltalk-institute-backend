<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::where('role_id', 2)->get();
        return view('Admin.teachers.index', compact('users'));
    }

    public function fetch()
    {
        $teachers = Teacher::with('user')->latest()->get();

        return response()->json([
            'data' => $teachers
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
        ]);

        Teacher::create([
            'user_id' => $request->user_id,
            'specialization' => $request->specialization,
            'experience' => $request->experience,
            'bio' => $request->bio,
            'status' => 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Teacher created successfully'
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'user_id' => 'required',
        ]);

        $teacher = Teacher::findOrFail($request->id);

        $teacher->update([
            'user_id' => $request->user_id,
            'specialization' => $request->specialization,
            'experience' => $request->experience,
            'bio' => $request->bio,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Teacher updated successfully'
        ]);
    }
    
    public function edit(Request $request)
    {
        return response()->json([
            'data' => Teacher::find($request->id)
        ]);
    }

    public function changeStatus(Request $request)
    {
        $teacher = Teacher::find($request->id);

        $teacher->status = $request->status;
        $teacher->save();

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully'
        ]);
    }

    public function destroy(Request $request)
    {
        Teacher::find($request->id)?->delete();

        return response()->json([
            'status' => true,
            'message' => 'Teacher deleted successfully'
        ]);
    }
}