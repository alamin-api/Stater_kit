<?php

namespace App\Http\Requests\TalentPool;

use Illuminate\Foundation\Http\FormRequest;

class AssignCandidateRequest extends FormRequest
{
    public function authorize()
    {
        // Only recruiters can assign candidates
        return $this->user()->hasRole('recruiter');
    }

    public function rules()
    {
        return [
            'candidate_id' => ['required', 'integer', 'exists:candidate_profiles,id'],
            'job_id'       => ['required', 'integer', 'exists:jobs,id'],
        ];
    }
}
