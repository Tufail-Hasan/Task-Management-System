<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressTracking extends Model
{
    protected $table = 'progress';

    protected $fillable = [
        'project_id',
        'completion',
        'notes'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
