<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntellectualProperty extends Model
{
    protected $fillable = [
    'type',
    'title',
    'owner',
    'registration_number',
    'description'
];
}
