<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class QuestionAnswer extends Model
{

    protected $table='question_answer_tbl';

    protected $guarded =[];


    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = QuestionAnswer::where('question_answer_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }


    /**
     * get matrix count.
     *
     * @param int $count
     * @return mixed
     */
    public static function getMatrixSize($campaign_id,$marix)
    {
        $data = \DB::table('question_tbl')->where('question_campaign_id',$campaign_id)->where('matrix_question_set',$marix)->count();
        return $data;
    }
}
