<?php

namespace App\MOdel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Upazila extends Model
{
    use SoftDeletes;
    protected $table = 'upazilas';
    protected $guarded = [];
}
