<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProfessionalInfo extends Model
{
    protected $table='professional_infos';
    protected $fillable = [
        'cv_id',
        'company_name',
        'date_of_join',
        'date_of_leave',
        'is_current',
        'responsibility'
    ];
}
