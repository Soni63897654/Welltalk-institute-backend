@extends('Admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
.dashboard-card {
    position: relative;
    border-radius: 18px;
    padding: 22px;
    background: linear-gradient(135deg, #ffffff, #f9fafc);
    border: 1px solid #eef0f5;
    transition: all 0.3s ease;
    text-decoration: none;
    display: block;
    color: inherit;
}

.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.card-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    margin-bottom: 12px;
}

.dashboard-title {
    font-size: 14px;
    color: #777;
}

.dashboard-count {
    font-size: 30px;
    font-weight: 700;
    margin-top: 5px;
}

.bg-users { background: #4e73df; }
.bg-categories { background: #1cc88a; }
.bg-courses { background: #f6c23e; }
</style>

<div class="page-header mb-4">
    <h3 class="page-title">Dashboard</h3>
</div>

<div class="row">

    <!-- USERS -->
    <div class="col-md-4 mb-3">
        <a href="{{ route('users.index') }}" class="dashboard-card">
            <div class="card-icon bg-users">
                <i class="fa fa-users"></i>
            </div>
            <div class="dashboard-title">Total Users</div>
            <div class="dashboard-count">{{ $userCount }}</div>
        </a>
    </div>

    <!-- CATEGORIES -->
    <div class="col-md-4 mb-3">
        <a href="{{ route('categories.index') }}" class="dashboard-card">
            <div class="card-icon bg-categories">
                <i class="fa fa-list"></i>
            </div>
            <div class="dashboard-title">Total Categories</div>
            <div class="dashboard-count">{{ $categoryCount }}</div>
        </a>
    </div>

    <!-- COURSES -->
    <div class="col-md-4 mb-3">
        <a href="{{ route('courses.index') }}" class="dashboard-card">
            <div class="card-icon bg-courses">
                <i class="fa fa-book"></i>
            </div>
            <div class="dashboard-title">Total Courses</div>
            <div class="dashboard-count">{{ $courseCount }}</div>
        </a>
    </div>

</div>

@endsection