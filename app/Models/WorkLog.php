<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLog extends Model
{
    protected $fillable = [
        'started_at',
        'finished_at',
        'is_office',
        'employee_name',
        'project_name',
        'task_name',
        'comment'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'is_office' => 'boolean',
    ];
}
