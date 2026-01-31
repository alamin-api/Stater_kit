<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationSettingsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'is_progress_enabled'       => $this->is_progress_enabled,
            'is_ai_enabled'             => $this->is_ai_enabled,
            'is_jobposting_enabled'     => $this->is_jobposting_enabled,
            'is_save_job_enabled'       => $this->is_save_job_enabled,
            'is_profile_update_enabled' => $this->is_profile_update_enabled,
            'is_account'                => $this->is_account,
        ];
    }
}
