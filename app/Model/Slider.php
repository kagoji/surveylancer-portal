<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Slider extends Model
{

    protected $table='slider_tbl';

    protected $fillable = [
        'slider_title',
        'slider_image',
        'slider_web_image',
        'slider_url',
        'slider_status',
        'slider_created_by',
        'slider_updated_by'
    ];
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = Slider::where('slider_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }

    /**
     * @param  $id
     * get single content.
     *
     * @return mixed
     */
    public static function getSingleContent($id)
    {
        $data = Slider::where('slider_status',1)
            ->where('id',$id)
            ->first();
        return $data;
    }

    
    /**
     * get all Api content.
     *
     * @return mixed
     */
    public static function getAllSliderContent()
    {
        $data = DB::table('slider_tbl')
            ->leftjoin('category_tbl', 'slider_tbl.slider_category', '=', 'category_tbl.id')
            ->where('slider_status',1)
            ->orderBy('slider_tbl.id','desc')
            ->limit(10)
            ->get();
        return $data;
    }

}
