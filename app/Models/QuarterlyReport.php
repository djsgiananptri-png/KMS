<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuarterlyReport extends Model
{

    protected $fillable = [
        'project_title',
        'project_leader',
        'highlights',
        'originality',
        'problems',
        'solutions',
        'prepared_by',
        'date',
        'attachment'  
    ];

}