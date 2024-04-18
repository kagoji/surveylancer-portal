<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EducationInfo extends Model
{
    protected $table='education_infos';
    protected $fillable = [
        'cv_id',
        'level_of_education',
        'board',
        'institute_name',
        'result',
        'passing_year'
    ];
}
