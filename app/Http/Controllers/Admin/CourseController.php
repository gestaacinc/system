<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage; 
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;
use App\Enums\CourseType;  
use App\Models\Sector;
use Illuminate\Http\Request; 

class CourseController extends Controller
{
 public function index(Request $request): Response
    {
        $courses = Course::with('sector')
            ->latest()
            // UPDATED: A single, powerful search query
            ->when($request->input('search'), function ($query, $search) {
                // Group the where clauses to ensure correct SQL logic
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('qualification', 'like', "%{$search}%")
                        // This searches the 'name' column on the related 'sectors' table
                        ->orWhereHas('sector', function ($sectorQuery) use ($search) {
                            $sectorQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->paginate(10)
            ->withQueryString();

        $sectors = Sector::orderBy('name')->get();

        return Inertia::render('Admin/Courses/Index', [
            'courses' => $courses,
            'sectors' => $sectors, // Still needed for the create/edit modal
            'filters' => $request->only(['search']), // Only pass the search filter back
        ]);
    }
 public function store(CourseRequest $request): RedirectResponse
    {
        // This is the key line. It returns ONLY the data that has validation rules.
        $data = $request->validated();

        if ($data['course_type'] === CourseType::TESDA->value) {
            $data['title'] = $data['qualification'];
        }

        if (empty($data['slug'])) {
            $slugSource = $data['course_type'] === CourseType::TESDA->value ? $data['qualification'] : $data['title'];
            $data['slug'] = Str::slug($slugSource);
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('course_images', 'public');
        }

        Course::create($data); // This will now only receive clean, valid data.

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        // Also key here for updates.
        $data = $request->validated();

        if ($data['course_type'] === CourseType::TESDA->value) {
            $data['title'] = $data['qualification'];
        }

        if (empty($data['slug'])) {
            $slugSource = $data['course_type'] === CourseType::TESDA->value ? $data['qualification'] : $data['title'];
            $data['slug'] = Str::slug($slugSource);
        }

        if ($request->hasFile('image')) {
            if ($course->image_path) {
                Storage::disk('public')->delete($course->image_path);
            }
            $data['image_path'] = $request->file('image')->store('course_images', 'public');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }
    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }
     public function show(Course $course): Response
    {
        // Eager load batches with their enrollment count
        $course->load(['batches' => function ($query) {
            $query->withCount('enrollments')->latest();
        }]);

        return Inertia::render('Admin/Courses/Show', [
            'course' => $course,
        ]);
    }
}