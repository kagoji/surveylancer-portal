<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CvInfo extends Model
{
    protected $table='cv_infos';

    protected $fillable = [
        'user_id',
        'uuid',
        'fast_name',
        'last_name',
        'father_name',
        'mother_name',
        'date_of_birth',
        'gender',
        'religion',
        'marital_status',
        'nationality',
        'nid',
        'present_address',
        'permanent_address',
        'user_status',
        'user_profile_image'
    ];

    public function getOtherInfo()
    {
        return $this->hasOne(OtherInfo::class, 'cv_id', 'id');
    }

    public function getEducationInfo()
    {
        return $this->hasMany(EducationInfo::class, 'cv_id', 'id');
    }

    public function getProfessionInfo()
    {
        return $this->hasMany(ProfessionalInfo::class, 'cv_id', 'id');
    }

    public function getReferanceInfo()
    {
        return $this->hasMany(ReferanceInfo::class, 'cv_id', 'id');
    }

    public function getSkillInfo()
    {
        return $this->hasMany(SkillInfo::class, 'cv_id', 'id');
    }

    public function getTrainingInfo()
    {
        return $this->hasMany(TrainingInfo::class, 'cv_id', 'id');
    }
}
