<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiProvider extends Model
{
    protected $fillable = ['provider_name', 'slug', 'provider_type', 'api_base_url', 'api_key_env_name', 'default_model', 'default_temperature', 'timeout_seconds', 'is_active', 'notes'];

    protected $casts = ['is_active' => 'boolean', 'default_temperature' => 'float'];

    public function runs(): HasMany
    {
        return $this->hasMany(AiRun::class);
    }
}
