<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectWorkPlan extends Model
{
    protected $fillable = [
        'program',
        'project_title',
        'objectives',
        'activities',
        'target',
        'accomplishments',

        'jan','feb','mar','apr','may','jun',
        'jul','aug','sep','oct','nov','dec',

        'publications',
        'patents',
        'products',
        'people_services',
        'partnerships',
        'policy'
    ];
}