<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransformationStage;


class TransformationStageController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 6);

        $stages = TransformationStage::where('status', 1)
            ->orderBy('sort_order')
            ->paginate($perPage)
            ->through(function ($item) {

                $item->image_url =
                    (!empty($item->image) &&
                    file_exists(public_path('uploads/transformation-stages/'.$item->image)))
                    ? asset('uploads/transformation-stages/'.$item->image)
                    : asset('assets/images/default-stage.png');

                return $item;
            });

        return response()->json([
            'status' => true,
            'message' => 'Transformation stages fetched successfully',
            'data' => $stages
        ]);
    }
}
