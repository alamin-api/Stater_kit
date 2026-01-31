<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            "profile_data" => "required|array",
            'profile_data.country' => 'required|string',
            'profile_data.state' => "required|string",
            'profile_data.city' => "required|string",
            'profile_data.postal_code' => "required|string",
            'phone' => "required|string",

            'referrer_id' => 'nullable|exists:users,id',
            'is_draft' => 'nullable|boolean',
            'education' => 'nullable|array',
            'education.*.institution' => 'required|string|max:255',
            'education.*.degree' => 'required|string|max:255',
            'education.*.field_of_study' => 'nullable|string|max:255',
            'education.*.is_completed' => 'nullable|boolean',
            'employment' => 'nullable|array',
            'employment.*.employer' => 'required|string|max:255',
            'employment.*.job_title' => 'required|string|max:255',
            'employment.*.start_year'  => 'required|digits:4',
            'employment.*.start_month' => 'required|max:2|between:1,12',
            'employment.*.end_year'    => 'nullable|digits:4',
            'employment.*.end_month'   => 'nullable|max:2|between:1,12',
            'employment.*.is_current' => 'nullable|boolean',
            'employment.*.description' => 'nullable|string',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:100',
            'languages' => 'nullable|array',
            'languages.*.language' => 'required|string|max:100',
            'languages.*.proficiency' => 'required|in:beginner,intermediate,advanced,native',
            // 'cover_letter' => 'nullable|string',
            'cv_id' => "required|exists:media,id",
            'questionnaire_data' => 'nullable|array',
            'questionnaire_data.*.id' => 'required|integer',
            'questionnaire_data.*.answer' => 'required',
            'media' => 'nullable|array',
            'media.*.file' => 'nullable|file|mimes:pdf,doc,txt,docx,jpg,jpeg,png|max:5120', // 5MB max


        ];
    }

    public function messages(): array
    {
        return [
            'job_id.required' => 'Job selection is required',
            'job_id.exists' => 'Selected job does not exist',
            'candidate_profile_id.required' => 'Candidate profile is required',
            'candidate_profile_id.exists' => 'Candidate profile does not exist',
            'education.*.institution.required' => 'Institution name is required',
            'education.*.degree.required' => 'Degree is required',
            'employment.*.company.required' => 'Company name is required',
            'employment.*.position.required' => 'Position is required',
            'languages.*.proficiency.in' => 'Invalid proficiency level',
            'media.*.file.max' => 'File size cannot exceed 10MB',
        ];
    }
}
