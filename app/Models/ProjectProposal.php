<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProposal extends Model
{
    protected $fillable = [
        'program_name',
        'project_title',
        'project_leader',
        'project_staff',
        'start_date',
        'completion_date',
        'description',
        'objectives',
        'methodologies',
        'prepared_by',
        'attachment'
    ];
}