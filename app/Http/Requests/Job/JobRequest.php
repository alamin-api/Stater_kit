<?php
namespace App\Http\Requests\Job;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class JobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('job')?->id;

        return [
            'title'                    => 'required|string|max:255',
            'slug'                     => 'required|string|max:255|unique:job,slug,' . $id,
            'description'              => 'required|string',
            'description_preview'      => 'required|string',
            'requirements'             => 'required|string',
            'location_id'              => 'required|exists:addresses,id',
            'category_id'              => 'required|exists:taxonomies,id',
            'sub_category_id'          => "nullable|array",
            'sub_category_id.*'        => 'required|exists:taxonomies,id',
            'contract_type_id'         => 'nullable|exists:taxonomies,id',
            'job_type'                 => 'required|in:Part Time,Full Time',
            'skills'                   => 'nullable|array',
            'skills.*'                 => 'required',
            'experience_level_id'      => 'required|exists:taxonomies,id',
            'work_model'               => 'required|in:remote,hybrid,onsite',
            'status'                   => 'required|in:draft,online,offline,archived',
            'metadata'                 => 'nullable|array',
            'metadata.*.question'      => 'required|string|max:500',
            'metadata.*.question_type' => 'required|in:text,textarea,radio,checkbox,dropdown,file',
            'metadata.*.options'       => 'required_if:metadata.*.question_type,radio,checkbox,dropdown|array',
            'metadata.*.options.*'     => 'string|max:255',
        ];
    }

    protected function prepareForValidation(): void
    {
        $mergeData = ['slug' => Str::slug(trim(strtolower($this->slug ?? $this->title)))];

        if (! $this->route('job')) {
            $mergeData['code']       = generateCode();
            $mergeData['created_by'] = Auth::id();
        }

        if ($this->status != 'draft' && ! $this->route('job')?->published_at) {
            $mergeData['published_at'] = now();
        }

        $this->merge($mergeData);
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        if (! $this->route('job')) {
            $validated['code']       = $this->code;
            $validated['created_by'] = $this->created_by;
        }

        if (isset($this->published_at)) {
            $validated['published_at'] = $this->published_at;
        }

        return is_null($key) ? $validated : data_get($validated, $key, $default);
    }

    public function messages(): array
    {
        return [
            'title.required'               => 'Job title is required.',
            'slug.required'                => 'Job slug is required.',
            'slug.unique'                  => 'This slug is already taken.',
            'description.required'         => 'Job description is required.',
            'description_preview.required' => 'Description preview is required.',
            'requirements.required'        => 'Job requirements are required.',
            'location_id.required'         => 'Location is required.',
            'location_id.exists'           => 'Selected location is invalid.',
            'category_id.required'         => 'Job category is required.',
            'category_id.exists'           => 'Selected category is invalid.',
            'sub_category_id.required'     => 'Job function is required.',
            'sub_category_id.exists'       => 'Selected job function is invalid.',
            'skills.*.exists'              => 'One or more selected skills are invalid.',
            'work_model.required'          => 'Work model is required.',
            'work_model.in'                => 'Work model must be remote, hybrid, or onsite.',
            'job_type.required'            => 'Job type is required.',
            'job_type.in'                  => 'Job type must be part time or full time.',
            'status.required'              => 'Job status is required.',
            'status.in'                    => 'Status must be draft or published.',
        ];
    }
}
