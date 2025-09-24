<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(Request $request): Response
        {
            // Get ALL active batches for the modal dropdown
            $allBatches = Batch::with(['course:id,title']) // Only get id and title from course for efficiency
                ->where('is_active', true)
                ->whereHas('course', fn ($q) => $q->where('is_active', true))
                ->latest('start_date')
                ->get();

            // Calculate available slots for each batch
            $allBatches->transform(function ($batch) {
                $enrolledCount = $batch->enrollments()->count(); // This could be optimized if needed
                $batch->available_slots = $batch->total_slots - $enrolledCount;
                return $batch;
            });

            // NOTE: We've removed the search and pagination for the main page view for now.
            // The search logic will live inside the modal.

            return Inertia::render('Public/Index', [
                'batches' => $allBatches,
            ]);
        }


    // NEW: Method to show a single batch detail page
    public function show(Batch $batch): Response
    {
        // Eager load relationships for the detail view
        $batch->load(['course.sector', 'enrollments']);

        // Calculate available slots
        $batch->available_slots = $batch->total_slots - $batch->enrollments->count();

        return Inertia::render('Public/Show', [
            'batch' => $batch
        ]);
    }
}