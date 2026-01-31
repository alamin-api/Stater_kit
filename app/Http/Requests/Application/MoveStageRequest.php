<?php
namespace App\Http\Requests\Application;

use App\Http\Requests\BaseRequest;

class MoveStageRequest extends BaseRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stage_id' => 'required|exists:pipeline_stages,id',
        ];
    }

}
