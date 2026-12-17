<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkoutPlanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'goal' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'days_per_week' => ['required', 'integer', 'min:1', 'max:7'],
            'duration_minutes' => ['nullable', 'integer', 'min:10', 'max:300'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'exercises' => ['required', 'array', 'min:1', 'max:20'],
            'exercises.*.name' => ['required', 'string', 'max:100'],
            'exercises.*.day' => ['nullable', 'string', 'max:30'],
            'exercises.*.sets' => ['required', 'integer', 'min:1', 'max:20'],
            'exercises.*.reps' => ['required', 'string', 'max:30'],
            'exercises.*.rest_seconds' => ['nullable', 'integer', 'min:0', 'max:600'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'exercises.required' => 'Voeg minimaal één oefening toe aan je workoutplan.',
            'exercises.min' => 'Voeg minimaal één oefening toe aan je workoutplan.',
        ];
    }
}
