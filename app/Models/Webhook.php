<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    protected $guarded = [];
    protected $hidden  = ['created_at', 'updated_at'];
    protected $casts   = [
        'id'         => 'integer',
        'tenant_id'  => 'integer',
        'payload'    => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tenant()
    {return $this->belongsTo(Tenant::class);}
}
