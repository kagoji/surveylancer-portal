<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CampaignParticipate extends Model
{

    protected $table='campaign_participate_tbl';

    protected $fillable = [
        'participate_campaign_id',
        'participate_campaign_name',
        'campaign_participate_mobile',
        'campaign_participate_surveyer_mobile',
        'campaign_participate_anonymous',
        'campaign_participate_occupation',
        'campaign_participate_age',
        'campaign_participate_district',
        'campaign_participate_post_code',
        'campaign_participate_zone',
        'campaign_participate_address',
        'campaign_participate_longitude',
        'campaign_participate_latitude',
        'participate_prize_amount',
        'complete_participation',
        'disclose_name',
        'permission_for_analysis',
        'campaign_participate_status',
        'campaign_participate_created_by',
        'campaign_participate_updated_by'
    ];

    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = CampaignParticipate::where('payment_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }

    /**
     * get all Participate.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_participate =  CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->count();
        return $total_participate;
    }


    /**
     * get all content.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllValidParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_valid_participate =  CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->where('complete_participation', "1")
            ->count();
        return $total_valid_participate;
    }


    /**
     * get all Anonymous Participate.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllAnonymousParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_participate =  CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->where('campaign_participate_mobile', NULL)
            ->count();
        return $total_participate;
    }


    /**
     * get all verified Participate.
     *
     * @param $assign_campaign_id
     * @param $assign_surveyer_mobile
     * @return mixed
     */
    public static function getAllVerifiedParticipate($assign_campaign_id, $assign_surveyer_mobile)
    {

        $total_participate =  CampaignParticipate::where('participate_campaign_id', $assign_campaign_id)
            ->where('campaign_participate_surveyer_mobile', $assign_surveyer_mobile)
            ->where('campaign_participate_mobile','!=', NULL)
            ->count();
        return $total_participate;
    }


    /**
     * get Session Question Submit.
     *
     * @return mixed
     */
    public static function getSessionSubmitQuestionAnswer($survey_question_received)
    {
        try {

            $now = date("Y-m-d H:is:s");

            $all_question_id = $survey_question_received['answer_question_id'];
            $all_question_answer_title = $survey_question_received['question_answer_title'];
            $all_question_answer_type = $survey_question_received['question_answer_type'];
            $all_question_option_answer_type = $survey_question_received['question_option_answer_type'];
            $answer_campaign_id = $survey_question_received['campaign_id'];
            $answer_campaign_title = $survey_question_received['campaign_title'];
            $all_question_earn_points = $survey_question_received['question_points'];
            $campaign_participate_anonymous = \Session::getId();

            $campaign_check = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',\Auth::user()->user_mobile)->first();

            $anonymous=0;
            if(isset($campaign_check->id))
                $anonymous=1;

            $participate_info = \DB::table('participate_tbl')->where('participate_mobile',\Auth::user()->user_mobile)->first();

            $all_question_answer_data = [];
            $total_earn_points =0;
            \DB::beginTransaction();
            if(count($all_question_id)>0){

                foreach ($all_question_id as $key => $question ){

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_'.$question;

                    if(isset($survey_question_received[$question_answer_array])&& count($survey_question_received[$question_answer_array])>0){

                        $total_earn_points = $total_earn_points+$all_question_earn_points[$key];

                        $question_answer_data['answer_campaign_id']=$answer_campaign_id;
                        $question_answer_data['answer_question_id']=$question;

                        if($anonymous==0)
                            $question_answer_data['answer_participate_mobile']=\Auth::user()->user_mobile;
                        else
                            $campaign_participate_data['answer_participate_anonymous']=$campaign_participate_anonymous;


                        $question_answer_data['question_answer_type']=isset($all_question_answer_type[$key])?$all_question_answer_type[$key]:'';
                        $question_answer_data['question_answer_title']= isset($all_question_answer_title[$key])?$all_question_answer_title[$key]:'';

                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['updated_at']=$now;

                        foreach ($survey_question_received[$question_answer_array] as $node => $answer){

                            if(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='text')){
                                $question_answer_data['question_answer_text_value']= $answer;
                            }elseif(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='audio')){
                                $question_answer_data['question_answer_audio_value']= $answer;
                            }else{
                                $temp = explode('_', $answer);
                                $option_key = end($temp);
                                $option_name = 'question_answer_option_' . $option_key;
                                if($option_key)
                                    $question_answer_data[$option_name] = isset($temp[0]) ? $temp[0] : '';
                            }
                        }

                        $all_question_answer_data[]= $question_answer_data;
                        $question_answer_submit = QuestionAnswer::insert($question_answer_data);
                        System::EventLogWrite('Insert.QuestionAnswer Table',json_encode($question_answer_data));
                    }

                }
            }

            #AnswerSubmit
            if(count($all_question_answer_data)>0){



                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                $campaign_participate_data['participate_campaign_name']=$answer_campaign_title;
                $campaign_participate_data['campaign_participate_status']=1;
                $campaign_participate_data['complete_participation']=count($all_question_answer_data)==count($all_question_id)?1:0;
                $campaign_participate_data['participate_prize_amount']=$total_earn_points;
                $campaign_participate_data['updated_at']=$now;
                $campaign_participate_data['permission_for_analysis']= isset($survey_question_received['permission_for_analysis']) && ($survey_question_received['permission_for_analysis'] == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at']=$now;



                if($anonymous==0){

                    $campaign_participate_data['campaign_participate_mobile']=\Auth::user()->user_mobile;
                    $campaign_participate_data['campaign_participate_occupation']=$participate_info->participate_occupation;
                    $campaign_participate_data['campaign_participate_age']=$participate_info->participate_age;
                    $campaign_participate_data['campaign_participate_district']=$participate_info->participate_district;
                    $campaign_participate_data['campaign_participate_post_code']=$participate_info->participate_post_code;
                    $campaign_participate_data['campaign_participate_zone']=$participate_info->participate_zone;
                    $campaign_participate_data['campaign_participate_address']=$participate_info->participate_address;
                    $campaign_participate_data['disclose_name']=$survey_question_received['disclose_name'];

                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                    #QuestionPointUpdate
                    $participate_points=($participate_info->participate_total_earn_points)+($total_earn_points);
                    $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',\Auth::user()->user_mobile)->update(array( 'participate_total_earn_points' => $participate_points));
                    System::EventLogWrite('Update.Participate Points',$participate_points);


                }else{

                    $campaign_participate_data['campaign_participate_anonymous']=$campaign_participate_anonymous;
                    $campaign_participate_data['disclose_name']=1;
                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_anonymous' => $campaign_participate_anonymous,
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                }

                System::EventLogWrite('Insert.CampaginParticiapte Table',json_encode($campaign_participate_insertOrUpdate));

            }

            \Session::flash('success','Survey Campaign Successfully completed');


            #RewardPageCacheRemove
            \Cache::forget('portal_gift_history_'.\Auth::user()->user_mobile);
            \Cache::forget('portal_participate_history_'.\Auth::user()->user_mobile);
            \DB::commit();
            return 1;


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            \Session::flash('errormessage',$e->getMessage());
            return 0;
        }

    }

    /**
     * get Constraint Session Question Submit.
     *
     * @return mixed
     */
    public static function getConstraintSessionSubmitQuestionAnswer($all_question_answer_data)
    {
        try {

            $now = date("Y-m-d H:is:s");

            $campaign_participate_anonymous = \Session::getId();
            if(\Auth::check()){
                $participate_info = \DB::table('participate_tbl')->where('participate_mobile',\Auth::user()->user_mobile)->first();
                if(!isset($participate_info->id))
                    throw new \Exception('participate Data Missing!');
            }

            $total_earn_points =0;
            \DB::beginTransaction();
            if(count($all_question_answer_data)>0){

                foreach ($all_question_answer_data as $key => $question ){

                    $question_answer_data = [];
                    #GetAnswerOption
                    $total_earn_points = $total_earn_points+$question['question_points'];
                    $question_answer_data['answer_campaign_id']=$question['answer_campaign_id'];
                    $question_answer_data['answer_question_id']=$question['answer_question_id'];
                    $question_answer_data['answer_participate_anonymous']=$campaign_participate_anonymous;

                    if(\Auth::check())
                        $question_answer_data['answer_participate_mobile']=\Auth::user()->user_mobile;

                    $question_answer_data['question_answer_type']=$question['question_type'];
                    $question_answer_data['question_answer_title']= $question['question_answer_title'];

                    $question_answer_data['question_answer_status']=0;
                    $question_answer_data['updated_at']=$now;

                    if(isset($question['question_option_answer_type']) && ($question['question_option_answer_type']=='text')){
                        $question_answer_data['question_answer_text_value']= $question['question_answer_text_value'];
                    }else{
                        $option_name = 'question_answer_option_'.$question['question_answer_option_key'];
                        $question_answer_data[$option_name] = $question[$option_name];
                    }

                    //$question_answer_submit = QuestionAnswer::insert($question_answer_data);
                    if(\Auth::check()){
                        $question_answer_submit_insertOrUpdate = QuestionAnswer::updateOrCreate(
                            [
                                'answer_participate_mobile' => $question_answer_data['answer_participate_mobile'],
                                'participate_campaign_id' => $question_answer_data['answer_campaign_id'],
                                'answer_question_id' => $question_answer_data['answer_question_id']
                            ],
                            $question_answer_data
                        );
                    }else{
                        $question_answer_submit_insertOrUpdate = QuestionAnswer::updateOrCreate(
                            [
                                'campaign_participate_anonymous' => $campaign_participate_anonymous,
                                'participate_campaign_id' => $question_answer_data['answer_campaign_id'],
                                'answer_question_id' => $question_answer_data['answer_question_id']
                            ],
                            $question_answer_data
                        );
                        
                    }

                    

                    System::EventLogWrite('Insert.QuestionAnswer Table',json_encode($question_answer_submit_insertOrUpdate));
                }
            }

            #AnswerSubmit
            if(count($all_question_answer_data)>0){

                $campaign_info = \DB::table('campaign_tbl')->where('id',$all_question_answer_data[0]['answer_campaign_id'])->first();

                $answer_campaign_id = $campaign_info->id;

                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                $campaign_participate_data['participate_campaign_name']=$campaign_info->campaign_title;
                $campaign_participate_data['campaign_participate_status']=1;
                $campaign_participate_data['complete_participation']=1;
                $campaign_participate_data['participate_prize_amount']=$total_earn_points;
                $campaign_participate_data['updated_at']=$now;
                $campaign_participate_data['permission_for_analysis']= isset($all_question_answer_data['permission_for_analysis']) && ($all_question_answer_data['permission_for_analysis'] == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at']=$now;



                if(\Auth::check()){

                    $campaign_participate_data['campaign_participate_mobile']=\Auth::user()->user_mobile;
                    $campaign_participate_data['campaign_participate_occupation']=$participate_info->participate_occupation;
                    $campaign_participate_data['campaign_participate_age']=$participate_info->participate_age;
                    $campaign_participate_data['campaign_participate_district']=$participate_info->participate_district;
                    $campaign_participate_data['campaign_participate_post_code']=$participate_info->participate_post_code;
                    $campaign_participate_data['campaign_participate_zone']=$participate_info->participate_zone;
                    $campaign_participate_data['campaign_participate_address']=$participate_info->participate_address;
                    $campaign_participate_data['disclose_name']=isset($all_question_answer_data['disclose_name']) && ($all_question_answer_data['disclose_name'] == 'yes') ? 1 : 0;

                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                    #QuestionPointUpdate
                    $participate_points=($participate_info->participate_total_earn_points)+($total_earn_points);
                    $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',\Auth::user()->user_mobile)->update(array( 'participate_total_earn_points' => $participate_points));
                    System::EventLogWrite('Update.Participate Points',$participate_points);


                }else{

                    $campaign_participate_data['campaign_participate_anonymous']=$campaign_participate_anonymous;
                    $campaign_participate_data['disclose_name']=1;
                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_anonymous' => $campaign_participate_anonymous,
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                }

                System::EventLogWrite('Insert.CampaginParticiapte Table',json_encode($campaign_participate_insertOrUpdate));

            }

            //\Session::flash('success','Survey Campaign Successfully completed');
            #RewardPageCacheRemove
            if(\Auth::check()){
                \Cache::forget('portal_gift_history_'.\Auth::user()->user_mobile);
                \Cache::forget('portal_participate_history_'.\Auth::user()->user_mobile);
            }
            \DB::commit();
            return 1;


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            \Session::flash('errormessage',$e->getMessage());
            return 0;
        }

    }
    /**
     * get Campaign Session Submit Question Answer.
     *
     * @return mixed
     */
    public static function getCampaignSessionSubmitQuestionAnswer($all_question_answer_data)
    {
        try {

            $now = date("Y-m-d H:i:s");

            $campaign_participate_anonymous = \Session::getId();
            if(\Auth::check()){
                $participate_info = \DB::table('participate_tbl')->where('participate_mobile',\Auth::user()->user_mobile)->first();
                if(!isset($participate_info->id))
                    throw new \Exception('participate Data Missing!');
            }

            $total_earn_points =0;
            \DB::beginTransaction();
            if(count($all_question_answer_data)>0){

                foreach ($all_question_answer_data as $key => $question ){

                    $question_answer_data = [];
                    #GetAnswerOption
                    $total_earn_points = $total_earn_points+$question['question_points'];
                    $question_answer_data['answer_campaign_id']=$question['answer_campaign_id'];
                    $question_answer_data['answer_flow_id']=$question['answer_flow_id'];
                    $question_answer_data['answer_question_id']=$question['answer_question_id'];
                    $question_answer_data['answer_participate_anonymous']=$campaign_participate_anonymous;

                    if(\Auth::check())
                        $question_answer_data['answer_participate_mobile']=\Auth::user()->user_mobile;

                    $question_answer_data['question_answer_type']=$question['question_type'];
                    $question_answer_data['question_answer_title']= $question['question_answer_title'];

                    $question_answer_data['question_answer_status']=0;
                    $question_answer_data['updated_at']=$now;

                    if(isset($question['question_answer_type']) && ($question['question_answer_type']=='text')){
                        $question_answer_data['question_answer_text_value']= $question['question_answer_text_value'];
                        
                    }else{
                        $option_name = 'question_answer_option_'.$question['question_answer_option_key'];
                        $question_answer_data[$option_name] = $question[$option_name];
                    }

                    //$question_answer_submit = QuestionAnswer::insert($question_answer_data);
                   //update for multi question bug fix
                    if(\Auth::check()){
                        $question_answer_submit_insertOrUpdate = QuestionAnswer::updateOrCreate(
                            [
                                'answer_participate_mobile' => $question_answer_data['answer_participate_mobile'],
                                'answer_campaign_id' => $question_answer_data['answer_campaign_id'],
                                'answer_question_id' => $question_answer_data['answer_question_id']
                            ],
                            $question_answer_data
                        );
                    }else{
                        $question_answer_submit_insertOrUpdate = QuestionAnswer::updateOrCreate(
                            [
                                'answer_participate_anonymous' => $question_answer_data['answer_participate_anonymous'],
                                'answer_campaign_id' => $question_answer_data['answer_campaign_id'],
                                'answer_question_id' => $question_answer_data['answer_question_id']
                            ],
                            $question_answer_data
                        );
                        
                    }

                    System::EventLogWrite('Insert.QuestionAnswer Table',json_encode($question_answer_submit_insertOrUpdate));
                }
            }

            #AnswerSubmit
            if(count($all_question_answer_data)>0){

                $campaign_info = \DB::table('campaign_tbl')->where('id',$all_question_answer_data[0]['answer_campaign_id'])->first();

                $answer_campaign_id = $campaign_info->id;

                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                $campaign_participate_data['participate_campaign_name']=$campaign_info->campaign_title;
                $campaign_participate_data['campaign_participate_status']=1;
                $campaign_participate_data['complete_participation']=1;
                $campaign_participate_data['participate_prize_amount']=$total_earn_points;
                $campaign_participate_data['updated_at']=$now;
                $campaign_participate_data['permission_for_analysis']= isset($all_question_answer_data['permission_for_analysis']) && ($all_question_answer_data['permission_for_analysis'] == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at']=$now;



                if(\Auth::check()){

                    $campaign_participate_data['campaign_participate_mobile']=\Auth::user()->user_mobile;
                    $campaign_participate_data['campaign_participate_occupation']=$participate_info->participate_occupation;
                    $campaign_participate_data['campaign_participate_age']=$participate_info->participate_age;
                    $campaign_participate_data['campaign_participate_district']=$participate_info->participate_district;
                    $campaign_participate_data['campaign_participate_post_code']=$participate_info->participate_post_code;
                    $campaign_participate_data['campaign_participate_zone']=$participate_info->participate_zone;
                    $campaign_participate_data['campaign_participate_address']=$participate_info->participate_address;
                    $campaign_participate_data['disclose_name']=isset($all_question_answer_data['disclose_name']) && ($all_question_answer_data['disclose_name'] == 'yes') ? 1 : 0;

                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                    #QuestionPointUpdate
                    $participate_points=($participate_info->participate_total_earn_points)+($total_earn_points);
                    $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile',\Auth::user()->user_mobile)->update(array( 'participate_total_earn_points' => $participate_points));
                    System::EventLogWrite('Update.Participate Points',$participate_points);


                }else{

                    $campaign_participate_data['campaign_participate_anonymous']=$campaign_participate_anonymous;
                    $campaign_participate_data['disclose_name']=1;
                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_anonymous' => $campaign_participate_anonymous,
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                }

                System::EventLogWrite('Insert.CampaginParticiapte Table',json_encode($campaign_participate_insertOrUpdate));

            }

            //\Session::flash('success','Survey Campaign Successfully completed');
            #RewardPageCacheRemove
            if(\Auth::check()){
                \Cache::forget('portal_gift_history_'.\Auth::user()->user_mobile);
                \Cache::forget('portal_participate_history_'.\Auth::user()->user_mobile);
            }
            \DB::commit();
            return 1;


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            \Session::flash('errormessage',$e->getMessage());
            return 0;
        }

    }






}
