<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deadline extends Model
{
    protected $fillable = [
        'task_id',
        'deadline_date',
        'status',
        'notes'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
