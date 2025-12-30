<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'name',
        'ssh_user',
        'ip',
        'local_ip',
        'port',
        'os',
        'provider',
        'provider_id',
        'provider_data',
        'authentication',
        'public_key',
        'status',
        'auto_update',
        'progress',
        'progress_step',
        'updates',
        'last_update_check',
        'feature_data',
    ];

    protected $casts = [
        'project_id' => 'integer',
        'user_id' => 'integer',
        'port' => 'integer',
        'provider_data' => 'json',
        'authentication' => 'encrypted:json',
        'auto_update' => 'boolean',
        'progress' => 'float',
        'updates' => 'integer',
        'last_update_check' => 'datetime',
        'feature_data' => 'json',
        'os' => OperatingSystem::class,
        'status' => ServerStatus::class,
    ];

    protected $hidden = [
        'authentication',
    ];
    
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function sites(): HasMany
    {
        return $this->hasMany(Site::class);
    }
}