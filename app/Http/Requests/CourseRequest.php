<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\CourseType;
use App\Enums\TesdaProgramType;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('Super Admin');
    }

    public function rules(): array
    {
        // Get the course ID from the route, if we are updating a course
        $courseId = $this->route('course') ? $this->route('course')->id : null;
        $courseType = $this->input('course_type');

        return [
            'title' => [Rule::requiredIf($courseType === CourseType::CUSTOM->value), 'nullable', 'string', 'max:255'],
            
            // THE FIX IS HERE: We add the $courseId to the unique rule.
            // This tells Laravel: "The slug must be unique, BUT you can ignore the row with this ID".
            'slug' => ['required', 'string', 'max:255', Rule::unique('courses')->ignore($courseId)],
            
            'description' => 'required|string',
            'is_active' => 'required|boolean',
            'course_type' => ['required', Rule::in(array_column(CourseType::cases(), 'value'))],
            'image' => ['nullable', 'image', 'max:2048'],
            
            // TESDA-specific rules
            'qualification' => [Rule::requiredIf($courseType === CourseType::TESDA->value), 'nullable', 'string', 'max:255'],
            'tesda_program_type' => [Rule::requiredIf($courseType === CourseType::TESDA->value), 'nullable', Rule::in(array_column(TesdaProgramType::cases(), 'value'))],
            'level' => [Rule::requiredIf($courseType === CourseType::TESDA->value), 'nullable', 'string', 'max:255'],
            'duration' => [Rule::requiredIf($courseType === CourseType::TESDA->value), 'nullable', 'string', 'max:255'],
            
            // Sector rule
            'sector_id' => ['required', 'integer', Rule::exists('sectors', 'id')],
        ];
    }
}