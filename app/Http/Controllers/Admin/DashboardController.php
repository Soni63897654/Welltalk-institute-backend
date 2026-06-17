<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Category;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'userCount' => User::count(),
            'categoryCount' => Category::count(),
            'courseCount' => Course::count(),
        ];

        return view('admin.dashboard', $data);
    }
}