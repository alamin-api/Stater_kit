<?php
namespace App\Http\Requests\Pipeline;

use App\Http\Requests\BaseRequest;
use Illuminate\Support\Str;

class PipelineRequest extends BaseRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'               => ['required', 'string', 'max:255'],
            'stages'              => ['required', 'array'],
            'stages.*.id'         => ['nullable', 'integer', 'exists:pipeline_stages,id'],
            'stages.*.name'       => ['required', 'string', 'max:255'],
            'stages.*.slug'       => ['required', 'string', 'max:255'],
            'stages.*.sort_order' => ['nullable', 'integer'],
        ];
    }    
}
