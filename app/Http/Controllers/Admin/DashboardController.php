<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        // Fetch statistics
        $stats = [
            'totalCourses' => Course::count(),
            'activeBatches' => Batch::where('is_active', true)->count(),
            'totalStudents' => User::role('Student')->count(),
            'pendingEnrollments' => Enrollment::whereIn('status', ['Pending Review', 'Payment Under Review'])->count(),
        ];

        // Fetch recent courses
        $recentCourses = Course::withCount('batches')->latest()->take(5)->get();

        // Fetch enrollments requiring action
        $actionableEnrollments = Enrollment::with('user', 'batch.course')
            ->whereIn('status', ['Pending Review', 'Payment Under Review'])
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentCourses' => $recentCourses,
            'actionableEnrollments' => $actionableEnrollments,
        ]);
    }
}