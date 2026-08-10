<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'project_name',
        'description',
        'status',
        'priority',
        'start_date',
        'due_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date'   => 'date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [];

    /**
     * Valid status values as defined in REQUIREMENTS.md
     */
    public const STATUSES = ['Planning', 'In Progress', 'On Hold', 'Completed'];

    /**
     * Valid priority values as defined in REQUIREMENTS.md
     */
    public const PRIORITIES = ['Low', 'Medium', 'High'];
}
