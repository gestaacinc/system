<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function store(Batch $batch): RedirectResponse
    {
        $user = Auth::user();

        // 1. Check if user is already enrolled
        $existingEnrollment = Enrollment::where('user_id', $user->id)
            ->where('batch_id', $batch->id)
            ->exists();

        if ($existingEnrollment) {
            return redirect()->route('dashboard')->with('error', 'You are already enrolled in this training.');
        }

        // 2. Check for available slots (re-check on the server for safety)
        $enrolledCount = Enrollment::where('batch_id', $batch->id)->count();
        if ($enrolledCount >= $batch->total_slots) {
            return back()->with('error', 'Sorry, this training is now fully booked.');
        }

        // 3. Create the enrollment
        Enrollment::create([
            'user_id' => $user->id,
            'batch_id' => $batch->id,
            'status' => 'Booked (Pending Docs)', // From our business rules
            'reserved_until' => now()->addHours(48), // From our business rules
        ]);

        return redirect()->route('dashboard')->with('success', 'Slot successfully reserved! Please upload your documents within 48 hours.');
    }
}