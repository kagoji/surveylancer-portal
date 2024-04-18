<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TrainingInfo extends Model
{
    protected $table='training_infos';
    //

    protected $fillable = [
        'cv_id',
        'training_title',
        'country',
        'topic_cover',
        'training_year',
        'institute_name',
        'duration',
        'location'
    ];
}
