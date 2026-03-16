<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectPhase extends Model
{
    protected $fillable = ['team_id', 'phase_name', 'progress_percentage', 'is_active'];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'phase_id');
    }
}
