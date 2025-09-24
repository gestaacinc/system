<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BatchController extends Controller
{
    // NEW: Method to show all batches in one place
    public function index(Request $request): Response
    {
        $batches = Batch::with('course:id,title') // Eager load course title
            ->latest()
            ->paginate(10);

        $courses = Course::orderBy('title')->get(['id', 'title']); // For the modal dropdown

        return Inertia::render('Admin/Batches/Index', [
            'batches' => $batches,
            'courses' => $courses,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'schedule_type' => 'required|string|in:date_range,specific_dates',
            'start_date' => 'required_if:schedule_type,date_range|nullable|date',
            'end_date' => 'required_if:schedule_type,date_range|nullable|date|after_or_equal:start_date',
            'specific_dates' => 'required_if:schedule_type,specific_dates|nullable|array',
            'specific_dates.*' => 'date', // Validate each item in the array is a date
            'total_slots' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'is_private' => 'required|boolean',
            'is_active' => 'required|boolean',
        ]);

        $batch = Batch::create($validated);

        if ($validated['schedule_type'] === 'specific_dates' && !empty($validated['specific_dates'])) {
            foreach ($validated['specific_dates'] as $date) {
                $batch->schedules()->create(['schedule_date' => $date]);
            }
        }

        return redirect()->route('admin.batches.index')
            ->with('success', 'Batch created successfully.');
    }
// You would apply similar logic to the update() method

    public function update(Request $request, Batch $batch): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            // ... same rules as store ...
        ]);

        $batch->update($validated);

        return redirect()->route('admin.batches.index')
            ->with('success', 'Batch updated successfully.');
    }

    public function destroy(Batch $batch): RedirectResponse
    {
        $batch->delete();

        return redirect()->route('admin.batches.index')
            ->with('success', 'Batch deleted successfully.');
    }
}