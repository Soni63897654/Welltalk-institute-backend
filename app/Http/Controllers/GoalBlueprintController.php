<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\GoalSnapshot;

class GoalBlueprintController extends Controller
{
    // ================= FETCH SNAPSHOT =================
    // public function fetch(Request $request)
    // {
    //     $snapshot = GoalSnapshot::where('user_id', $request->user_id)
    //         ->where('screen', $request->screen)
    //         ->when($request->task_id, function ($q) use ($request) {
    //             return $q->where('task_id', $request->task_id);
    //         })
    //         ->when($request->loop_no, function ($q) use ($request) {
    //             return $q->where('loop_no', $request->loop_no);
    //         })
    //         ->latest()->first();
    //     if (!$snapshot) {
    //         return response()->json([
    //             'success' => true,
    //             'is_default' => true,
    //             'snapshot' => [
    //                 'selected_areas' => [],
    //                 'ratings' => [],
    //                 'tasks' => []
    //             ]
    //         ]);
    //     }
    //     return response()->json([
    //         'success' => true,
    //         'snapshot' => json_decode($snapshot->snapshot_json, true) ?? []
    //     ]);
    // }

    public function fetch(Request $request)
    {
        $snapshot = GoalSnapshot::where('user_id', $request->user_id)
            ->where('screen', $request->screen)
            ->when($request->task_id, function ($q) use ($request) {
                return $q->where('task_id', $request->task_id);
            })
            ->when($request->loop_no, function ($q) use ($request) {
                return $q->where('loop_no', $request->loop_no);
            })
            ->when($request->status, function ($q) use ($request) {
                return $q->where('status', $request->status);
            })
            ->latest()
            ->first();
        if (!$snapshot) {
            return response()->json([
                'success' => true,
                'is_default' => true,
                'snapshot' => [
                    'selected_areas' => [],
                    'ratings' => [],
                    'tasks' => []
                ]
            ]);
        }
        return response()->json([
            'success' => true,
            'snapshot' => json_decode($snapshot->snapshot_json, true) ?? []
        ]);
    }
    // ================= SAVE SNAPSHOT =================
    public function submit(Request $request)
    {
        $loopNo = $request->loop_no ?? 1;
        $snapshot = GoalSnapshot::create([
            'user_id'       => $request->user_id,
            'goal_id'       => $request->goal_id,
            'task_id'       => $request->task_id,
            'screen'        => $request->screen,
            'loop_no'       => $loopNo,
            'status'        => $request->status,
            'snapshot_json' => json_encode($request->snapshot)
        ]);
        if ($request->status === 'cant_do') {
            return response()->json([
                'success'       => true,
                'next_loop_no'  => $loopNo + 1,
                'reload'        => true,
                'data'          => $snapshot
            ]);
        }
        return response()->json([
            'success' => true,
            'completed' => true,
            'data' => $snapshot
        ]);
    }

    // ================= DELETE SNAPSHOT =================
    public function delete(Request $request)
    {
        GoalSnapshot::where('user_id', $request->user_id)->delete();
        return response()->json([
            'success' => true,
            'reset' => true,
            'default_snapshot' => [
                'selected_areas' => [],
                'ratings' => [],
                'tasks' => []
            ]
        ]);
    }
}