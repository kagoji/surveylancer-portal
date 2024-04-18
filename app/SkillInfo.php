<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SkillInfo extends Model
{
    protected $table='skill_infos';
    //

    protected $fillable = [
        'cv_id',
        'skill_name',
        'where_learn'
    ];
}
