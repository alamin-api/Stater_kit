<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_progress_enabled'       => 'boolean',
        'is_ai_enabled'             => 'boolean',
        'is_jobposting_enabled'     => 'boolean',
        'is_save_job_enabled'       => 'boolean',
        'is_profile_update_enabled' => 'boolean',
        'is_account'                => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
