<?php

namespace App\Http\Controllers;

use App\User;
use App\Model\Gift;
use App\Model\Common;
use App\Model\System;
use App\Model\Surveyer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Model\QuestionAnswer;
use App\Model\SurveyerAssign;
use App\Model\CampaignParticipate;
use Illuminate\Support\Facades\DB;
use App\Model\ParticipateJoinPoint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class SurveyController extends Controller
{
    public function __construct(Request $request)
    {

        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     * Survey Question Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function question($campaign_id)
    {

    //    return 'eeer';
    //    echo en2bnNumber(11231154);exit;
        try {

            $campaign_id = base64_decode($campaign_id);

            if (!strpos($campaign_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

//            echo $campaign_id; exit;

//            return $this->demoSurveyQuestionPage($campaign_id);

            #CampaignLiveCheck
            $current_date = date("Y-m-d");

            $campaign_valid = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->first();

            if($campaign_valid->campaign_status==0){
                return $this->demoSurveyQuestionPage($campaign_id);
            }


            $campaign_validation = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->where('campaign_tbl.campaign_status', 1)
                ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                //->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                //->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();

//            $zone_count = explode(",", $campaign_validation->campaign_zone);

//            echo '<pre>';
//            print_r($campaign_validation);exit;


            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }

            #CampaingZoneChecking
//            if(isset($campaign_validation->campaign_zone) && !empty($campaign_validation->campaign_zone)){
            if($campaign_validation->is_login_required==1){
                if(\Auth::check()){

                    if(isset($campaign_validation->campaign_postcode) && !empty($campaign_validation->campaign_postcode)){

                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->where('campaign_tbl.campaign_postcode','like', "%".\Auth::user()->post_code."%")
                        ->first();

                    }else{
                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->first();
                    }
                    
                    
                    if(!isset($zone_validation->id)){
                        throw new \Exception('Your zone is not eligible for this Campaign ');
                    }
                }else{
                    return redirect('/survey-login')->with('message','Please login or Registration required to participate this campaign');
                }
            }




            #CampaignTargetCheck
            if (\Auth::check() && isset($campaign_validation->id)) {
                if(\Auth::user()->user_role == 'surveyer'){
                    $total_surveyer_participant = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile', '!=', Null)
                        ->count();

                    if ($total_surveyer_participant >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }

                }
                if(\Auth::user()->user_role == 'participate'){
                    $total_valid_participate = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_mobile', '!=', Null)
                        ->count();

                    if ($total_valid_participate >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }
                }
            }


            #Checking
            if (\Auth::check()) {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', \Auth::user()->user_mobile)->first();

                if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');

            }else{
                $campaign_participate_anonymous = \Session::getId();
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $campaign_participate_anonymous)->first();
                if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');
            }

            #CampaingInfo And CampaignQuestion
            $portal_campaign_info = Cache::remember('portal_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {

                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)

                    ->where('campaign_tbl.is_conditional_question','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();

                $all_question = \DB::table('question_tbl')->where('question_campaign_id', $campaign_id)->where('question_status', '1')->orderby('question_position', 'asc')->get();

                $response['all_question'] = $all_question;
                $response['campaign_info'] = $campaign_info;

                return $response;
            });


            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');


            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';

            return view('frontend.pages.survey-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage()); 
        }

    }


    public function demoSurveyQuestionPage($campaign_id){

        try {

            #CampaingInfo And CampaignQuestion
            $portal_campaign_info = Cache::remember('portal_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {

                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();

                $all_question = \DB::table('question_tbl')->where('question_campaign_id', $campaign_id)->where('question_status', '1')->orderby('question_position', 'asc')->get();

                $response['all_question'] = $all_question;
                $response['campaign_info'] = $campaign_info;

                return $response;


            });


            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');


            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';

            return view('frontend.pages.demo-survey-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }

    }
    /**
     * Anonymous Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyQuestionSubmitForAnonymous(Request $request)
    {
        try {

            // return $request->all();

            $now = date("Y-m-d H:i:s");

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_answer_type = $request->question_answer_type;
            $all_question_option_answer_type = $request->question_option_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;
            $campaign_participate_anonymous = \Session::getId();

            $campaign_check = \DB::table('campaign_participate_tbl')->where('participate_campaign_id', $answer_campaign_id)->where('campaign_participate_anonymous', $campaign_participate_anonymous)->first();


            if (isset($campaign_check->id)) {
                throw new \Exception('You Have already participate');
            }


            $all_question_answer_data = [];
            $total_earn_points = 0;
            \DB::beginTransaction();
            if (count($all_question_id) > 0) {

                foreach ($all_question_id as $key => $question) {

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_' . $question;

                    if (isset($request->$question_answer_array) && count($request->$question_answer_array) > 0) {

                        $total_earn_points = $total_earn_points + $all_question_earn_points[$key];

                        $question_answer_data['answer_campaign_id'] = $answer_campaign_id;
                        $question_answer_data['answer_question_id'] = $question;
                        $question_answer_data['answer_participate_anonymous'] = $campaign_participate_anonymous; #new
                        $question_answer_data['question_answer_type'] = isset($all_question_answer_type[$key]) ? $all_question_answer_type[$key] : '';
                        $question_answer_data['question_answer_title'] = isset($all_question_answer_title[$key]) ? $all_question_answer_title[$key] : '';

                        $question_answer_data['question_answer_status'] = 0;
                        $question_answer_data['created_at'] = $now;
                        $question_answer_data['updated_at'] = $now;

                        foreach ($request->$question_answer_array as $node => $answer) {

                            if(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='text')){
                                $question_answer_data['question_answer_text_value']= $answer;
                            }elseif(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='audio')){
                                $question_answer_data['question_answer_audio_value']= $answer;
                            }else{
                                $temp = explode('_', $answer);
                                $option_key = end($temp);
                                $option_name = 'question_answer_option_' . $option_key;
                                $question_answer_data[$option_name] = isset($temp[0]) ? $temp[0] : '';
                            }
                        }

                        // $all_question_answer_data[] = $question_answer_data;
                        // $question_answer_submit = QuestionAnswer::insert($question_answer_data);

                        // echo count($question_answer_data);

                        if(count($question_answer_data)>8){
                            $all_question_answer_data[] = $question_answer_data;
                        }    
                        if (count($all_question_answer_data) > 0) {                    
                        $question_answer_submit = QuestionAnswer::insert($question_answer_data);
                        }
                        System::EventLogWrite('Insert.QuestionAnswer Table', json_encode($question_answer_data));
                    }

                }

                System::CustomLogWritter('temp', 'question_log_check', json_encode($all_question_answer_data));
            }

            // echo count($all_question_answer_data);
            // echo '<pre>';
            // print_r($all_question_answer_data);
            // exit ;

            #AnswerSubmit
            if (count($all_question_answer_data) > 0) {


                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id'] = $answer_campaign_id;
                $campaign_participate_data['participate_campaign_name'] = $answer_campaign_title;
                $campaign_participate_data['campaign_participate_anonymous'] = $campaign_participate_anonymous;
                $campaign_participate_data['disclose_name'] = 1;
                $campaign_participate_data['campaign_participate_status'] = 1;
                $campaign_participate_data['complete_participation'] = count($all_question_answer_data) == count($all_question_id) ? 1 : 0;
                $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                $campaign_participate_data['updated_at'] = $now;
                $campaign_participate_data['permission_for_analysis'] = isset($request->permission_for_analysis) && ($request->permission_for_analysis == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at'] = $now;
                $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                    [
                        'campaign_participate_anonymous' => $campaign_participate_anonymous,
                        'participate_campaign_id' => $answer_campaign_id,
                    ],
                    $campaign_participate_data
                );
                System::EventLogWrite('Insert.CampaginParticiapte Table', json_encode($campaign_participate_insertOrUpdate));


                \DB::commit();
            }

            \Session::flash('success', 'Successfully completed');
            return 1;


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return 0;
        }
    }

    public function saveAudio(Request $request){
        
        if ($request->hasFile('audio')) {
            $audio = $request->file('audio');
            $random = rand(1,999999);

            $fileName = $random.time().'_'.'recorded_audio.wav'; // Name for the uploaded file

            // Move the uploaded file to the desired location
            $audio->move(public_path('uploads'), $fileName);

            return response()->json([
                'file_path' => 'https://surveylancer.com/uploads/'.$fileName,
                'message' => 'Audio saved successfully'
            ], 200);
        }

        return response()->json(['message' => 'No audio file received'], 400);
    }

    /**
     * Participate Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyQuestionSubmitForParticipate(Request $request)
    {
        try {

            $now = date("Y-m-d H:i:s");

            // echo '<pre>';
            // print_r($request->all());
            // exit ;
            

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_answer_type = $request->question_answer_type;
            $all_question_option_answer_type = $request->question_option_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;
            $campaign_participate_anonymous = \Session::getId();


            // echo count($all_question_id);
            

            

            $campaign_check = \DB::table('campaign_participate_tbl')->where('participate_campaign_id', $answer_campaign_id)->where('campaign_participate_mobile', \Auth::user()->user_mobile)->first();

            $anonymous = 0;
            if (isset($campaign_check->id))
                $anonymous = 1;

            $participate_info = \DB::table('participate_tbl')->where('participate_mobile', \Auth::user()->user_mobile)->first();

            $all_question_answer_data = [];
            $total_earn_points = 0;

            \DB::beginTransaction();
            if (count($all_question_id) > 0) {

                foreach ($all_question_id as $key => $question) {

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_' . $question;

                    if (isset($request->$question_answer_array) && count($request->$question_answer_array) > 0) {

                        $asd = 'question_'.$all_question_id[$key];           

                        if(isset($request->$asd[0])){
                            $question_earn_point = $all_question_earn_points[$key];                            
                        }else{
                            $question_earn_point = 0;
                        }

                        

                        $total_earn_points = $total_earn_points + $question_earn_point;

                       

                        $question_answer_data['answer_campaign_id'] = $answer_campaign_id;
                        $question_answer_data['answer_question_id'] = $question;

                        if ($anonymous == 0)
                            $question_answer_data['answer_participate_mobile'] = \Auth::user()->user_mobile;
                        else
                            $campaign_participate_data['answer_participate_anonymous'] = $campaign_participate_anonymous;


                        $question_answer_data['question_answer_type'] = isset($all_question_answer_type[$key]) ? $all_question_answer_type[$key] : '';
                        $question_answer_data['question_answer_title'] = isset($all_question_answer_title[$key]) ? $all_question_answer_title[$key] : '';

                        $question_answer_data['question_answer_status'] = 0;
                        $question_answer_data['created_at'] = $now;
                        $question_answer_data['updated_at'] = $now;


                        foreach ($request->$question_answer_array as $node => $answer) {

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


                        // echo count($question_answer_data);
                        if(count($question_answer_data)>8){
                            $all_question_answer_data[] = $question_answer_data;
                        }    
                        if (count($all_question_answer_data) > 0) {                    
                        $question_answer_submit = QuestionAnswer::insert($question_answer_data);
                        }
                        System::EventLogWrite('Insert.QuestionAnswer Table', json_encode($question_answer_data));
                    }

                }
            }

            // echo $total_earn_points;exit;

            // echo count($all_question_answer_data);
            // echo '<pre>';
            // print_r($all_question_answer_data);
            // exit ;

            #AnswerSubmit
            if (count($all_question_answer_data) > 0) {


                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id'] = $answer_campaign_id;
                $campaign_participate_data['participate_campaign_name'] = $answer_campaign_title;
                $campaign_participate_data['campaign_participate_status'] = 1;
                $campaign_participate_data['complete_participation'] = count($all_question_answer_data) == count($all_question_id) ? 1 : 0;
                $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                $campaign_participate_data['updated_at'] = $now;
                $campaign_participate_data['permission_for_analysis'] = isset($request->permission_for_analysis) && ($request->permission_for_analysis == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at'] = $now;


                if ($anonymous == 0) {

                    $campaign_participate_data['campaign_participate_mobile'] = \Auth::user()->user_mobile;
                    $campaign_participate_data['campaign_participate_occupation'] = $participate_info->participate_occupation;
                    $campaign_participate_data['campaign_participate_age'] = $participate_info->participate_age;
                    $campaign_participate_data['campaign_participate_district'] = $participate_info->participate_district;
                    $campaign_participate_data['campaign_participate_post_code'] = $participate_info->participate_post_code;
                    $campaign_participate_data['campaign_participate_zone'] = $participate_info->participate_zone;
                    $campaign_participate_data['campaign_participate_address'] = $participate_info->participate_address;
                    $campaign_participate_data['disclose_name'] = $request->disclose_name;

                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                    #QuestionPointUpdate
                    $participate_points = ($participate_info->participate_total_earn_points) + ($total_earn_points);
                    $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile', \Auth::user()->user_mobile)->update(array('participate_total_earn_points' => $participate_points));

                    System::EventLogWrite('Update.Participate Points', $participate_points);


                } else {

                    $campaign_participate_data['campaign_participate_anonymous'] = $campaign_participate_anonymous;
                    $campaign_participate_data['disclose_name'] = 1;
                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_anonymous' => $campaign_participate_anonymous,
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                }

                System::EventLogWrite('Insert.CampaginParticiapte Table', json_encode($campaign_participate_insertOrUpdate));

            }

            #RewardPageCacheRemove
            \Cache::forget('portal_gift_history_' . \Auth::user()->user_mobile);
            \Cache::forget('portal_participate_history_' . \Auth::user()->user_mobile);


            \DB::commit();
            return redirect('/survey')->with('success', "Successfully completed");


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', 'Something wrong happened');
        }
    }


    /**
     * Question Answer Received
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyQuestionAnswerReceived(Request $request)
    {
        try {

            $now = date("Y-m-d H:i:s");
            $received_data = $request->all();
            Session::put('survey_question_received', $received_data);
            System::EventLogWrite('Insert.SessionLog', json_encode($received_data));
            return 1;

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            \Session::flash('errormessage', 'Something wrong happened');
            return 0;
        }
    }

    /**
     * Gift claim request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function giftClaimRequestSubmit(Request $request, $mobile, $gift_id)
    {
        try {

            $now = date("Y-m-d H:i:s");
            $user_mobile = base64_decode($mobile);

            $participate_mobile = base64_decode($mobile);
            $request_gift_id = $gift_id;

            $existing_participate_info = \DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->first();
            $gift_info = Gift::where('gift_status', 1)->where('id', $request_gift_id)->where('gift_campaign_id', NULL)->first();


            if (!is_numeric($participate_mobile) || strlen($participate_mobile) != 11)
                throw new \Exception('Empty or Invalid Mobile Number');

            if (!isset($existing_participate_info->id) && !isset($gift_info->id))
                throw new \Exception("Invalid participate or gift info");


            $gift_points = $gift_info->gift_points;
            $participate_earn_points = $existing_participate_info->participate_total_earn_points;
            $participate_paid_points = $existing_participate_info->participate_total_paid_points;
            $participate_points = $participate_earn_points - $participate_paid_points;

            if ($participate_points >= $gift_points) {

                \DB::beginTransaction();
                #GitfEarnTblInsert
                $data['earn_paid_user_type'] = 'participate';
                $data['earn_paid_participate_id'] = $existing_participate_info->id;
                $data['earn_paid_participate_mobile'] = $participate_mobile;
                $data['participate_paid_points'] = $gift_info->gift_points;
                $data['earn_paid_date'] = date('Y-m-d');
                $data['earn_paid_payment_type'] = 'gift';
                $data['request_gift_id'] = $request_gift_id;
                $data['earn_paid_amount'] = !empty($gift_info->gift_amount) ? $gift_info->gift_amount : 0;
                $data['earn_paid_status'] = 0;
                $data['earn_paid_created_by'] = \Auth::user()->id;
                $data['earn_paid_updated_by'] = \Auth::user()->id;
                $data['created_at'] = $now;

                $insert = \DB::table('earn_paid_tbl')->insert($data);
                System::EventLogWrite('Insert.earn_paid_tbl', json_encode($data));

                #ParticiapteUpdate
                $participate_data['participate_total_paid_points'] = ($existing_participate_info->participate_total_paid_points) + ($data['participate_paid_points']);

                $participate_data['participate_updated_by'] = \Auth::user()->id;

                $participate_update = \DB::table('participate_tbl')->where('id', $existing_participate_info->id)->update($participate_data);
                System::EventLogWrite('update.participate_tbl', json_encode($participate_data));

                \DB::commit();

                #GiftHistoryRemove
                \Cache::forget('portal_gift_history_' . \Auth::user()->user_mobile);
                \Cache::forget('portal_participate_history_' . \Auth::user()->user_mobile);


                $success_message = "Congratulations!  You have successfully claimed " . (isset($gift_info->gift_name) ? $gift_info->gift_name : '') . ". " . (isset($gift_info->gift_points) ? $gift_info->gift_points : '') . " Points have been deducted from your account. Typically it requires " . (isset($gift_info->gift_get) ? $gift_info->gift_get : '') . " days to get the gift. Keep in touch.";
                return redirect('/reward')->with('success', $success_message);


            } else return redirect('/reward')->with('errormessage', 'You do not have sufficient points.');


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/reward')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Surveyer Participate Assign Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyParticipateAssignPage($campaign_id)
    {
        try {

            $now = date("Y-m-d H:i:s");
            if (\Auth::check() && (\Auth::user()->user_role != 'surveyer'))
                throw new \Exception('You are not authorized user');

            $campaign_id = base64_decode($campaign_id);

            if (!strpos($campaign_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

            #CampaignLiveCheck
            $current_date = date("Y-m-d");
            $campaign_validation = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->where('campaign_tbl.campaign_status', 1)
                ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();

            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }

            #CampaingFisibilityCheck
            $select_campaign = \DB::table('campaign_tbl')->where('id', $campaign_id)->where('campaign_status', '1')->orderby('id', 'desc')->first();
            if (!isset($select_campaign->id))
                throw new \Exception("Campaign is not available");

            #CampaingLimit Check
            $campaign_participate_count = \DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)->where('campaign_participate_surveyer_mobile', \Auth::user()->user_mobile)->where('campaign_participate_mobile', '!=', NULL)->count();

            $assign_surveyer_info = SurveyerAssign::where('assign_campaign_id', $campaign_id)->where('assign_surveyer_mobile', \Auth::user()->user_mobile)->first();

            $paid_campaign = isset($select_campaign->is_paid_campaign) ? $select_campaign->is_paid_campaign : 0;
            $campaign_target = isset($select_campaign->campaign_target_user) ? $select_campaign->campaign_target_user : 0;
            $surveyer_target = isset($assign_surveyer_info->assign_target) ? $assign_surveyer_info->assign_target : 0;

            if (($surveyer_target <= $campaign_participate_count))
                throw new \Exception("Your target data has been full filled. Count: " . $campaign_participate_count);


            $data['campaign_id'] = $campaign_id;
            $data['paid_campaign'] = $paid_campaign;
            $data['page_title'] = $this->page_title;

            return view('frontend.pages.participate-assign', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Surveyer Participate Assign Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyParticipateAssignSubmit(Request $request, $campaign_id)
    {
        try {
            if($request->paid_campaign==1){
                $validator = \Validator::make($request->all(), [
                    'paid_campaign' => 'required',
                    'participate_mobile' => 'required|numeric|digits:11',
                    'participate_name' => 'required|max:30',
                    'participate_gender' => 'required',
                ]);

            }else{

                $validator = \Validator::make($request->all(), [
                    'paid_campaign' => 'required',
                    'participate_name' => 'required|max:30',
                    'participate_gender' => 'required',
                ]);
            }


            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            if (\Auth::check() && (\Auth::user()->user_role != 'surveyer'))
                throw new \Exception('You are not authorized user');


            $now = date("Y-m-d H:i:s");
            $campaign_maz_id = $campaign_id;
            $campaign_maz_id = $campaign_maz_id."kq";
            $campaign_id = base64_decode($campaign_id);

            if (!strpos($campaign_id, "_")) {
                throw new \Exception('Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }
            $participate_mobile = $request->participate_mobile;
            $participate_name = $request->participate_name;
            $participate_gender = $request->participate_gender;




            #CampaingFisibilityCheck
            $select_campaign = \DB::table('campaign_tbl')->where('id', $campaign_id)->where('campaign_status', '1')->orderby('id', 'desc')->first();
            if (!isset($select_campaign->id))
                throw new \Exception("Campaign is not available");

            #CampaingLimit Check
            $campaign_participate_count = \DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)->where('campaign_participate_surveyer_mobile', \Auth::user()->user_mobile)->where('campaign_participate_mobile', '!=', NULL)->count();

            $assign_surveyer_info = SurveyerAssign::where('assign_campaign_id', $campaign_id)->where('assign_surveyer_mobile', \Auth::user()->user_mobile)->first();

            $paid_campaign = isset($select_campaign->is_paid_campaign) ? $select_campaign->is_paid_campaign : 0;
            $campaign_target = isset($select_campaign->campaign_target_user) ? $select_campaign->campaign_target_user : 0;
            $surveyer_target = isset($assign_surveyer_info->assign_target) ? $assign_surveyer_info->assign_target : 0;

            if (($surveyer_target <= $campaign_participate_count))
                throw new \Exception("Your target data has been full filled. Count: " . $campaign_participate_count);

            if (($paid_campaign == 1) && empty($participate_mobile))
                throw new \Exception("Participate Mobile Number is required");



            #CheckingParticipateMobileForCampaign
            if (!empty($participate_mobile)) {
                $campaign_participate_info = \DB::table('campaign_participate_tbl')
                    ->where('participate_campaign_id', $campaign_id)
                    ->where('campaign_participate_mobile', $participate_mobile)
                    //->where('campaign_participate_surveyer_mobile', \Auth::user()->user_mobile)
                    ->first();

                if (isset($campaign_participate_info->id))
                    throw new \Exception('This participate already participate in this campaign');


                #ParticipateCheck
                $participate_info = \DB::table('participate_tbl')->where('participate_mobile', $participate_mobile)->first();
                if(isset($participate_info->id)){

                    $participate_maz_id = base64_encode('parti_'.$participate_info->id);

                }else{
                    #JoiningPoints
                    $join_points = Common::signUpRewardPoint();
                    $participate_registration_confirm = array(
                        'participate_total_earn_points' => $join_points,
                        'participate_name' => $participate_name,
                        'participate_name_slug' => Str::slug($participate_name,'-'),
                        'participate_gender' => $participate_gender,
                        'participate_mobile' => $participate_mobile,
                        'created_at' => $now,
                    );

                    #RegisterParticiapte
                    \DB::beginTransaction();
                    $participate_registration_info = \DB::table('participate_tbl')->insertGetId($participate_registration_confirm);
                    System::EventLogWrite('insert,participate_tbl', json_encode($participate_registration_confirm));

                    $login_data['name'] = ucwords($participate_name);
                    $login_data['name_slug'] = Str::slug($participate_name,'-');
                    $login_data['user_type'] = 'app';
                    $login_data['user_role'] = 'participate';
                    $login_data['user_mobile'] = $participate_mobile;
                    $login_data['password'] = bcrypt('123456');
                    $login_data['plain_password'] = '123456';
                    $login_data['profile_complete_percent'] = 30;
                    $login_data['login_status'] = '0';
                    $login_data['status'] = 'active';
                    $login_data['created_at'] = $now;

                    $login_data_insert = \App\User::insert($login_data);

                    \DB::commit();
                    System::EventLogWrite('updateOrCreate, users', json_encode($login_data));

                    $participate_maz_id = base64_encode('parti_'.$participate_registration_info);
                }


                return redirect('/survey/participate-question/'.$campaign_maz_id.'/participate?type='.$participate_maz_id);

            }else{
                $participate_maz_id = base64_encode('parti_anonymous');
                return redirect('/survey/participate-question/'.$campaign_maz_id.'/anonymous?type='.$participate_maz_id);
            }

        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey/participate-assign/' . $campaign_maz_id . '/add')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Survey Question Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyParticipateQuestionPage(Request $request,$campaign_id,$participate_type)
    {
        try {


            if (\Auth::check() && (\Auth::user()->user_role != 'surveyer'))
                throw new \Exception('You are not authorized user');


            $campaign_maz_id = $campaign_id;
            #Remove "kq"
            $campaign_id =substr($campaign_id, 0, -2);

            $campaign_id = base64_decode($campaign_id);



            if (!strpos($campaign_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

            #CampaignLiveCheck
            $current_date = date("Y-m-d");
            $campaign_validation = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->where('campaign_tbl.campaign_status', 1)
                ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();

            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }

            #CampaingZoneChecking
//            if(isset($campaign_validation->campaign_zone) && !empty($campaign_validation->campaign_zone)){
            if($campaign_validation->is_login_required==1){
                if(\Auth::check()){
                    if(isset($campaign_validation->campaign_postcode) && !empty($campaign_validation->campaign_postcode)){

                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->where('campaign_tbl.campaign_postcode','like', "%".\Auth::user()->post_code."%")
                        ->first();

                    }else{
                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->first();
                    }

                    if(!isset($zone_validation->id)){
                        throw new \Exception('Your zone is not eligible for this Campaign ');
                    }
                }else{
                    return redirect('/survey-login')->with('message','Please login or Registration required to participate this campaign');
                }
            }

            #CampaignTargetCheck
            if (\Auth::check() && isset($campaign_validation->id)) {
                if(\Auth::user()->user_role == 'surveyer'){
                    $total_surveyer_participant = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile', '!=', Null)
                        ->count();

                    if ($total_surveyer_participant >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }

                }
                if(\Auth::user()->user_role == 'participate'){
                    $total_valid_participate = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_mobile', '!=', Null)
                        ->count();

                    if ($total_valid_participate >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }
                }
            }



            $participate_id = $request->type;
            $participate_id = base64_decode($participate_id);
            if (!strpos($participate_id, "_")) {
                throw new \Exception( 'Invalid Participate');
            } else {
                $participate_id = explode("_", $participate_id)[1];
            }

            #CheckingParticipateMobileForCampaign
            $participate_info = \DB::table('participate_tbl')->where('id', $participate_id)->first();
            if (!empty($participate_info->participate_mobile) && ($participate_type=='participate')) {
                $campaign_participate_info = \DB::table('campaign_participate_tbl')
                    ->where('participate_campaign_id', $campaign_id)
                    ->where('campaign_participate_mobile', $participate_info->participate_mobile)
                    //->where('campaign_participate_surveyer_mobile', \Auth::user()->user_mobile)
                    ->first();

                if (isset($campaign_participate_info->id))
                    throw new \Exception('You have already participate this campaign');
            }


            #CampaingInfo And CampaignQuestion
            $portal_campaign_info = Cache::remember('surveyer_participate_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {

                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();

                $all_question = \DB::table('question_tbl')->where('question_campaign_id', $campaign_id)->where('question_status', '1')->orderby('question_position', 'asc')->get();

                $response['all_question'] = $all_question;
                $response['campaign_info'] = $campaign_info;
                return $response;

            });

            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');


            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['participate_type'] = $participate_type;
            $data['participate_id'] = $participate_id;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';


            return view('frontend.pages.participate-assign-survey-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * Survey Participate Assign Anonymous Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyParticipateAssignQuestionSubmitForAnonymous(Request $request)
    {
        try {

            $now = date("Y-m-d H:i:s");

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_answer_type = $request->question_answer_type;
            $all_question_option_answer_type = $request->question_option_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;
            $campaign_participate_anonymous = uniqid();

            $participate_type= $request->survey_user_type;
            $participate_id= $request->participate_id;

            $answer_surveyer = Surveyer::where('surveyer_mobile','LIKE',\Auth::user()->user_mobile)->first();



            $all_question_answer_data = [];
            $total_earn_points = 0;
            \DB::beginTransaction();
            if (count($all_question_id) > 0) {

                foreach ($all_question_id as $key => $question) {

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_' . $question;

                    if (isset($request->$question_answer_array) && count($request->$question_answer_array) > 0) {

                        $total_earn_points = $total_earn_points + $all_question_earn_points[$key];

                        $question_answer_data['answer_campaign_id'] = $answer_campaign_id;
                        $question_answer_data['answer_question_id'] = $question;
                        $question_answer_data['answer_surveyer_id'] = $answer_surveyer->id;
                        $question_answer_data['answer_participate_anonymous'] = $campaign_participate_anonymous; #new
                        $question_answer_data['question_answer_type'] = isset($all_question_answer_type[$key]) ? $all_question_answer_type[$key] : '';
                        $question_answer_data['question_answer_title'] = isset($all_question_answer_title[$key]) ? $all_question_answer_title[$key] : '';

                        $question_answer_data['question_answer_status'] = 0;
                        $question_answer_data['created_at'] = $now;
                        $question_answer_data['updated_at'] = $now;

                        foreach ($request->$question_answer_array as $node => $answer) {

                            if(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='text')){
                                $question_answer_data['question_answer_text_value']= $answer;
                            }elseif(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='audio')){
                                $question_answer_data['question_answer_audio_value']= $answer;
                            }else{
                                $temp = explode('_', $answer);
                                $option_key = end($temp);
                                $option_name = 'question_answer_option_' . $option_key;
                                $question_answer_data[$option_name] = isset($temp[0]) ? $temp[0] : '';
                            }
                        }

                        $all_question_answer_data[] = $question_answer_data;
                        $question_answer_submit = QuestionAnswer::insert($question_answer_data);
                        System::EventLogWrite('Insert.Participate Assign QuestionAnswer Table', json_encode($question_answer_data));
                    }

                }

                System::CustomLogWritter('temp', 'question_log_check', json_encode($all_question_answer_data));
            }

            #AnswerSubmit
            if (count($all_question_answer_data) > 0) {


                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id'] = $answer_campaign_id;
                $campaign_participate_data['participate_campaign_name'] = $answer_campaign_title;
                $campaign_participate_data['campaign_participate_anonymous'] = $campaign_participate_anonymous;
                $campaign_participate_data['campaign_participate_surveyer_mobile'] = $answer_surveyer->surveyer_mobile;
                $campaign_participate_data['campaign_participate_status'] = 1;
                $campaign_participate_data['complete_participation'] = count($all_question_answer_data) == count($all_question_id) ? 1 : 0;
                $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                $campaign_participate_data['updated_at'] = $now;
                $campaign_participate_data['permission_for_analysis'] = isset($request->permission_for_analysis) && ($request->permission_for_analysis == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at'] = $now;
                $campaign_participate_data['campaign_participate_updated_by']=$answer_surveyer->id;
                $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                    [
                        'campaign_participate_anonymous' => $campaign_participate_anonymous,
                        'campaign_participate_surveyer_mobile' => $answer_surveyer->surveyer_mobile,
                        'participate_campaign_id' => $answer_campaign_id,
                    ],
                    $campaign_participate_data
                );
                System::EventLogWrite('Insert.Assign CampaginParticiapte Table', json_encode($campaign_participate_insertOrUpdate));


                \DB::commit();
            }

            return redirect('/survey')->with('success',"successfully completed");


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey/participate-question/'.base64_encode($answer_campaign_id).'kq/'.$participate_type.'?type='.base64_encode($participate_id));
        }
    }


    /**
     * Survey Participate Assign Participate Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyParticipateAssignQuestionSubmitForParticipate(Request $request)
    {
        try {

            // dd($request->all());exit;

            $now = date("Y-m-d H:i:s");

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_answer_type = $request->question_answer_type;
            $all_question_option_answer_type = $request->question_option_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;

            $participate_type= $request->survey_user_type;
            $participate_id= $request->participate_id;

            $participate_info = \DB::table('participate_tbl')->where('id', $participate_id)->first();

            if(!isset($participate_info->id))
                throw new \Exception('Invalid Participate');

            $campaign_check = \DB::table('campaign_participate_tbl')->where('participate_campaign_id', $answer_campaign_id)->where('campaign_participate_mobile', $participate_info->participate_mobile)->first();


            if(isset($campaign_check->id))
                throw new \Exception('You have already participate this campaign');


            $answer_surveyer = Surveyer::where('surveyer_mobile','LIKE',\Auth::user()->user_mobile)->first();



            $all_question_answer_data = [];
            $total_earn_points = 0;

            \DB::beginTransaction();
            if (count($all_question_id) > 0) {

                foreach ($all_question_id as $key => $question) {

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_' . $question;

                    if (isset($request->$question_answer_array) && count($request->$question_answer_array) > 0) {

                        $total_earn_points = $total_earn_points + $all_question_earn_points[$key];

                        $question_answer_data['answer_campaign_id'] = $answer_campaign_id;
                        $question_answer_data['answer_question_id'] = $question;
                        $question_answer_data['answer_participate_mobile'] = $participate_info->participate_mobile;
                        $question_answer_data['answer_surveyer_id'] = $answer_surveyer->id;

                        $question_answer_data['question_answer_type'] = isset($all_question_answer_type[$key]) ? $all_question_answer_type[$key] : '';
                        $question_answer_data['question_answer_title'] = isset($all_question_answer_title[$key]) ? $all_question_answer_title[$key] : '';

                        $question_answer_data['question_answer_status'] = 0;
                        $question_answer_data['created_at'] = $now;
                        $question_answer_data['updated_at'] = $now;

                        foreach ($request->$question_answer_array as $node => $answer) {

                            if(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='text')){
                                $question_answer_data['question_answer_text_value']= $answer;
                            }elseif(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='audio')){
                                $question_answer_data['question_answer_audio_value']= $answer;
                            }else{
                                $temp = explode('_', $answer);
                                $option_key = end($temp);
                                $option_name = 'question_answer_option_' . $option_key;
                                $question_answer_data[$option_name] = isset($temp[0]) ? $temp[0] : '';
                            }
                        }

                        $all_question_answer_data[] = $question_answer_data;
                        $question_answer_submit = QuestionAnswer::insert($question_answer_data);
                        System::EventLogWrite('Insert.QuestionAnswer Table', json_encode($question_answer_data));
                    }

                }
            }

            #AnswerSubmit
            if (count($all_question_answer_data) > 0) {


                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id'] = $answer_campaign_id;
                $campaign_participate_data['participate_campaign_name'] = $answer_campaign_title;
                $campaign_participate_data['campaign_participate_status'] = 1;
                $campaign_participate_data['complete_participation'] = count($all_question_answer_data) == count($all_question_id) ? 1 : 0;
                $campaign_participate_data['campaign_participate_surveyer_mobile'] = $answer_surveyer->surveyer_mobile;
                $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                $campaign_participate_data['updated_at'] = $now;
                $campaign_participate_data['permission_for_analysis'] = isset($request->permission_for_analysis) && ($request->permission_for_analysis == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at'] = $now;


                $campaign_participate_data['campaign_participate_mobile'] = $participate_info->participate_mobile;
                $campaign_participate_data['campaign_participate_occupation'] = $participate_info->participate_occupation;
                $campaign_participate_data['campaign_participate_age'] = $participate_info->participate_age;
                $campaign_participate_data['campaign_participate_district'] = $participate_info->participate_district;
                $campaign_participate_data['campaign_participate_post_code'] = $participate_info->participate_post_code;
                $campaign_participate_data['campaign_participate_zone'] = $participate_info->participate_zone;
                $campaign_participate_data['campaign_participate_address'] = $participate_info->participate_address;
                $campaign_participate_data['disclose_name'] = $request->disclose_name;

                $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                    [
                        'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                        'campaign_participate_surveyer_mobile' => $campaign_participate_data['campaign_participate_surveyer_mobile'],
                        'participate_campaign_id' => $answer_campaign_id,
                    ],
                    $campaign_participate_data
                );
                System::EventLogWrite('Insert.CampaginParticiapte Table', json_encode($campaign_participate_insertOrUpdate));

                #QuestionPointUpdate
                $participate_points = ($participate_info->participate_total_earn_points) + ($total_earn_points);
                $participate_point_update = \DB::table('participate_tbl')->where('participate_mobile', $participate_info->participate_mobile)->update(array('participate_total_earn_points' => $participate_points));

                System::EventLogWrite('Update.Participate Points', $participate_points);

            }

            #GitInfo
            $gift_info= Gift::where('gift_status',1)
                // ->where('is_virtual', 0)
                ->where('gift_campaign_id', $answer_campaign_id)
                ->first();

            if(!empty($gift_info) && (count($all_question_answer_data) == count($all_question_id)) && (count($all_question_answer_data) > 0)){

                $data['earn_paid_user_type']='participate';
                $data['earn_paid_participate_id']=$participate_info->id;
                $data['earn_paid_participate_mobile']=$participate_info->participate_mobile;
                $data['participate_paid_points']=$gift_info->gift_points;
                $data['earn_paid_date']=date('Y-m-d');
                $data['earn_paid_payment_type']='gift';
                $data['request_gift_id']=$gift_info->id;
                $data['earn_paid_campaign_id']=$answer_campaign_id;
                $data['earn_paid_amount']=!empty($gift_info->gift_amount)? $gift_info->gift_amount : 0;
                $data['payment_transaction_id']='';
                $data['earn_paid_for']='Paid campaign gift';
                $data['earn_paid_description']='Paid campaign gift';
                $data['earn_paid_status']= 1;
                $data['earn_paid_surveyer_id'] = $answer_surveyer->id;
                $data['earn_paid_surveyer_mobile'] = $answer_surveyer->surveyer_mobile;
                $data['earn_paid_created_by'] = $answer_surveyer->id;
                $data['earn_paid_updated_by'] = $answer_surveyer->id;
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                $insert=\DB::table('earn_paid_tbl')->insert($data);
                System::EventLogWrite('update,earn_paid_tbl',json_encode($data));

            }


            \DB::commit();
            return redirect('/survey')->with('success', "Successfully completed");


        } catch (\Exception $e) {
            \DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey/participate-question/'.base64_encode($answer_campaign_id).'kq/'.$participate_type.'?type='.base64_encode($participate_id));
        }
    }

    /**
     * Survey Constrain Question Page
     * @param campaing_id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyConstraintQuestionPage($campaign_id)
    {
        try {

            // echo $campaign_id; exit;

            // Session::put('constraint_all_question_answer_data', $all_question_answer_data);

            if (session()->has('constraint_all_question_answer_data')) {
                session()->forget('constraint_all_question_answer_data');
            }

            

            $campaign_id = base64_decode($campaign_id);

            if (!strpos($campaign_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

            #CampaignLiveCheck
            $current_date = date("Y-m-d");
            $campaign_validation = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->where('campaign_tbl.campaign_status', 1)
                ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();

            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }


            #CampaingZoneChecking
//            if(isset($campaign_validation->campaign_zone) && !empty($campaign_validation->campaign_zone)){
                if($campaign_validation->is_login_required==1){
                if(\Auth::check()){
                    if(isset($campaign_validation->campaign_postcode) && !empty($campaign_validation->campaign_postcode)){

                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->where('campaign_tbl.campaign_postcode','like', "%".\Auth::user()->post_code."%")
                        ->first();

                    }else{
                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->first();
                    }
                    if(!isset($zone_validation->id)){
                        throw new \Exception('Your zone is not eligible for this Campaign ');
                    }
                }else{
                    return redirect('/survey-login')->with('message','Please login or Registration required to participate this campaign');
                }
            }


            #CampaignTargetCheck
            if (\Auth::check() && isset($campaign_validation->id)) {
                if(\Auth::user()->user_role == 'surveyer'){
                    $total_surveyer_participant = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile', '!=', Null)
                        ->count();

                    if ($total_surveyer_participant >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }

                }
                if(\Auth::user()->user_role == 'participate'){
                    $total_valid_participate = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_mobile', '!=', Null)
                        ->count();

                    if ($total_valid_participate >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }
                }
            }





            #Checking
            if (\Auth::check()) {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', \Auth::user()->user_mobile)->first();
                if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');

            }else{
                $campaign_participate_anonymous = \Session::getId();
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $campaign_participate_anonymous)->first();
                if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');
            }


            if(Session::has('constraint_all_question_answer_data')){
                $all_question_answer_data = Session::get('constraint_all_question_answer_data');
                System::CustomLogWritter('temp', 'constraint_question_answwer_sessoion', json_encode($all_question_answer_data));
            }else $all_question_answer_data=[];

            $is_complete=0;
            #CampaingInfo
            $portal_campaign_info = Cache::remember('portal_constraint_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->where('campaign_tbl.is_conditional_question', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();
                $response['campaign_info'] = $campaign_info;

                return $response;

            });

            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');

            #LastQuestionCheck
            if(count($all_question_answer_data)>0){

                $last_question_array= end($all_question_answer_data);
                $last_answer_campaign_id = isset($last_question_array['answer_campaign_id']) ?$last_question_array['answer_campaign_id'] : '';
                $last_answer_question_id = isset($last_question_array['answer_question_id']) ?$last_question_array['answer_question_id'] : '';
                $last_answer_question_option = isset($last_question_array['question_answer_option_key']) ?$last_question_array['question_answer_option_key'] : '';

                $colum_option = 'question_for_option_'.$last_answer_question_option;

                $next_quition_id = \DB::table('conditional_question_details_tbl')->where('conditional_question_id',$last_answer_question_id)->where('conditional_question_campaign_id',$last_answer_campaign_id)->select($colum_option)->first();

                if(isset($next_quition_id->$colum_option))
                    $survey_question = \DB::table('question_tbl')->where('id', $next_quition_id->$colum_option)->where('question_status', '1')->get();
                else {
                    $is_complete =1;
                    $survey_question=[];
                }

            }else{
                $survey_question = \DB::table('question_tbl')->where('question_campaign_id', $campaign_id)->where('question_status', '1')->orderby('question_position', 'asc')->take(1)->get();
            }


            // $answer_campaign = session('constraint_all_question_answer_data');

            // if(isset($answer_campaign)){
            //     $answer_campaign_count = 1;

            // }else{
            //     $answer_campaign_count = count($answer_campaign)/2+1;
            // }


            if (session()->has('constraint_all_question_answer_data')) {
                // Session variable exists and is not null
                $answer_campaign = session('constraint_all_question_answer_data');
                $answer_campaign_count_new = count($answer_campaign)/2+1;
                $answer_campaign_count = round($answer_campaign_count_new, 0);              
            } else {
                $answer_campaign_count = 1;
            }

            $total_campaign = \DB::table('conditional_question_details_tbl')
                ->where('conditional_question_campaign_id', $campaign_id)                
                ->get();

                // $answer_campaign_count = 2;



                
            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['is_complete'] = $is_complete;
            $data['total_campaign'] = count($total_campaign);
            $data['answer_campaign'] = $answer_campaign_count;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';
            $data['survey_campaign_info']['all_question'] = $survey_question;


            return view('frontend.pages.survey-constraint-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * Constraint Answer Process
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyConstraintAnswerProcess (Request $request)
    {
        try {
      
            $now = date("Y-m-d H:i:s");
            // $data = 1;
            // return view('frontend.pages.survey-ajax-constraint-question');exit;

            // echo '</pre>';
            // print_r($request->all());
            // exit;

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_type = $request->question_type;
            $all_question_answer_type = $request->question_answer_type;
            $all_question_option_answer_type = $request->question_option_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;
            $campaign_participate_anonymous = \Session::getId();

            if(empty($answer_campaign_id))
                throw new \Exception('Inlvalid campaign answer');


            #EncodePlainCampaign
            $campaign_id= base64_encode('maz_'.$answer_campaign_id);


            #SessionCheckAnd AnswerInitalize
            if(Session::has('constraint_all_question_answer_data')){
                $all_question_answer_data = Session::get('constraint_all_question_answer_data');
                System::CustomLogWritter('temp', 'constraint_question_answwer_sessoion', json_encode($all_question_answer_data));
            }else{
                $all_question_answer_data = [];
            }



            #GivenAnswerProcess
            if (count($all_question_id) > 0) {

                foreach ($all_question_id as $key => $question) {

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_' . $question;

                    if (isset($request->$question_answer_array) && count($request->$question_answer_array) > 0) {

                        $question_answer_data['answer_campaign_id'] = $answer_campaign_id;
                        $question_answer_data['answer_question_id'] = $question;
                        $question_answer_data['answer_participate_anonymous'] = $campaign_participate_anonymous; #new
                        $question_answer_data['question_type'] = isset($all_question_type[$key]) ? $all_question_type[$key] : '';
                        $question_answer_data['question_answer_type'] = isset($all_question_answer_type[$key]) ? $all_question_answer_type[$key] : '';
                        $question_answer_data['question_answer_title'] = isset($all_question_answer_title[$key]) ? $all_question_answer_title[$key] : '';

                        $question_answer_data['question_points'] = $all_question_earn_points[$key];
                        $question_answer_data['question_answer_status'] = 0;
                        $question_answer_data['created_at'] = $now;
                        $question_answer_data['updated_at'] = $now;

                        $question_answer_data['question_answer_text_value']= isset($all_question_option_answer_type[$key]) ? $all_question_option_answer_type[$key] : '';

                        foreach ($request->$question_answer_array as $node => $answer) {

                            if(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='text')){
                                $question_answer_data['question_answer_text_value']= $answer;
                            }elseif(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='audio')){
                                $question_answer_data['question_answer_audio_value']= $answer;
                            }else{
                                $temp = explode('_', $answer);
                                $option_key = end($temp);
                                $option_name = 'question_answer_option_' . $option_key;
                                $question_answer_data[$option_name] = isset($temp[0]) ? $temp[0] : '';
                                $question_answer_data['question_answer_option_key'] = $option_key;
                            }
                        }

                        $all_question_answer_data[] = $question_answer_data;
                        #SessionStoredQuestionAnswer
                        Session::put('constraint_all_question_answer_data', $all_question_answer_data);
                        System::CustomLogWritter('constraint_survey', 'constraint_question_answwer_log', json_encode($question_answer_data));

                        $campaign_con_question = $this->conditionalSingleQuestion($campaign_id);
                        return $campaign_con_question;


                        // return redirect('/question/constraint/'.$campaign_id)->with('message', 'Answered Succeesfully');

                    }else throw new \Exception('Please Answer the given question');
                }

            }else  throw new \Exception('Question Info missing');

        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/question/constraint/'.$campaign_id)->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Constraint Answer Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */


     private function conditionalSingleQuestion($campaign_id){
        $campaign_id = base64_decode($campaign_id);

        if (!strpos($campaign_id, "_")) {
            throw new \Exception( 'Invalid Campaign');
        } else {
            $campaign_id = explode("_", $campaign_id)[1];
        }
        #CampaignLiveCheck
        $current_date = date("Y-m-d");
        $campaign_validation = \DB::table('campaign_tbl')
            ->where('campaign_tbl.id', $campaign_id)
            ->where('campaign_tbl.campaign_status', 1)
            ->where('campaign_tbl.is_hidden_campaign','!=', 1)
            ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
            ->first();

        if (!isset($campaign_validation->id)) {
            throw new \Exception( 'The campaign has been concluded.');
        }


        #CampaingZoneChecking
//            if(isset($campaign_validation->campaign_zone) && !empty($campaign_validation->campaign_zone)){
            if($campaign_validation->is_login_required==1){
            if(\Auth::check()){
                if(isset($campaign_validation->campaign_postcode) && !empty($campaign_validation->campaign_postcode)){

                    $zone_validation = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                    ->where('campaign_tbl.campaign_postcode','like', "%".\Auth::user()->post_code."%")
                    ->first();

                }else{
                    $zone_validation = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                    ->first();
                }
                if(!isset($zone_validation->id)){
                    throw new \Exception('Your zone is not eligible for this Campaign ');
                }
            }else{
                return redirect('/survey-login')->with('message','Please login or Registration required to participate this campaign');
            }
        }


        #CampaignTargetCheck
        if (\Auth::check() && isset($campaign_validation->id)) {
            if(\Auth::user()->user_role == 'surveyer'){
                $total_surveyer_participant = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                    ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile', '!=', Null)
                    ->count();

                if ($total_surveyer_participant >= $campaign_validation->campaign_target_user){
                    return redirect()->back()->with('message','The campaign participant numbers have been met.');
                }

            }
            if(\Auth::user()->user_role == 'participate'){
                $total_valid_participate = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                    ->where('campaign_participate_tbl.campaign_participate_mobile', '!=', Null)
                    ->count();

                if ($total_valid_participate >= $campaign_validation->campaign_target_user){
                    return redirect()->back()->with('message','The campaign participant numbers have been met.');
                }
            }
        }





        #Checking
        if (\Auth::check()) {
            $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', \Auth::user()->user_mobile)->first();
            if (isset($campaign_check->id))
                throw new \Exception('You have already completed the survey');

        }else{
            $campaign_participate_anonymous = \Session::getId();
            $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $campaign_participate_anonymous)->first();
            if (isset($campaign_check->id))
                throw new \Exception('You have already completed the survey');
        }


        if(Session::has('constraint_all_question_answer_data')){
            $all_question_answer_data = Session::get('constraint_all_question_answer_data');
            System::CustomLogWritter('temp', 'constraint_question_answwer_sessoion', json_encode($all_question_answer_data));
        }else $all_question_answer_data=[];

        $is_complete=0;
        #CampaingInfo
        $portal_campaign_info = Cache::remember('portal_constraint_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
            $campaign_info = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->where('campaign_tbl.campaign_status', 1)
                ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                ->where('campaign_tbl.is_conditional_question', 1)
                ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                ->first();
            $response['campaign_info'] = $campaign_info;

            return $response;

        });

        if (!isset($portal_campaign_info['campaign_info']->id))
            throw new \Exception('Invalid Campaign');

        #LastQuestionCheck
        if(count($all_question_answer_data)>0){

            $last_question_array= end($all_question_answer_data);
            $last_answer_campaign_id = isset($last_question_array['answer_campaign_id']) ?$last_question_array['answer_campaign_id'] : '';
            $last_answer_question_id = isset($last_question_array['answer_question_id']) ?$last_question_array['answer_question_id'] : '';
            $last_answer_question_option = isset($last_question_array['question_answer_option_key']) ?$last_question_array['question_answer_option_key'] : '';

            $colum_option = 'question_for_option_'.$last_answer_question_option;

            $next_quition_id = \DB::table('conditional_question_details_tbl')->where('conditional_question_id',$last_answer_question_id)->where('conditional_question_campaign_id',$last_answer_campaign_id)->select($colum_option)->first();

            if(isset($next_quition_id->$colum_option))
                $survey_question = \DB::table('question_tbl')->where('id', $next_quition_id->$colum_option)->where('question_status', '1')->get();
            else {
                $is_complete =1;
                $survey_question=[];
            }

        }else{
            $survey_question = \DB::table('question_tbl')->where('question_campaign_id', $campaign_id)->where('question_status', '1')->orderby('question_position', 'asc')->take(1)->get();
        }


        if (session()->has('constraint_all_question_answer_data')) {
            // Session variable exists and is not null
            $answer_campaign = session('constraint_all_question_answer_data');
            $answer_campaign_count_new = count($answer_campaign)/2+1;      
            $answer_campaign_count = round($answer_campaign_count_new, 0);          
        } else {
            $answer_campaign_count = 1;
        }

        $total_campaign = \DB::table('conditional_question_details_tbl')
            ->where('conditional_question_campaign_id', $campaign_id)                
            ->get();

        $data['survey_campaign_info'] = $portal_campaign_info;
        $data['campaign_id'] = $campaign_id;
        $data['is_complete'] = $is_complete;
        $data['total_campaign'] = count($total_campaign);
        $data['answer_campaign'] =  $answer_campaign_count;
        // $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
        // $data['page_title'] = 'Surveylancer wants to know your opinion';
        $data['survey_campaign_info']['all_question'] = $survey_question;


        return view('frontend.pages.survey-ajax-constraint-question', $data);
     }




    public function surveyConstraintQuestionAnswerSubmit (Request $request)
    {
        try {

            $now = date("Y-m-d H:i:s");
            #SessionCheckAnd AnswerInitalize
            if(Session::has('constraint_all_question_answer_data')){
                $all_question_answer_data = Session::get('constraint_all_question_answer_data');
                System::CustomLogWritter('temp', 'constraint_question_answwer_sessoion', json_encode($all_question_answer_data));
            }else{
                $all_question_answer_data = [];
            }

            if(count($all_question_answer_data)>0){

                $answer_submit =CampaignParticipate::getConstraintSessionSubmitQuestionAnswer($all_question_answer_data);

                Session::forget('constraint_all_question_answer_data');

                if($answer_submit=1)
                    return redirect('/survey')->with('message', 'Survey successfully completed');
                else  return redirect('/survey')->with('errormessage', 'Somethign wrong happened!');

            }else  throw new \Exception('Answer data not available');


        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Survey Classified Question Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyClassifiedQuestionPage($campaign_id)
    {
        try {

            $campaign_id = base64_decode($campaign_id);

            if (!strpos($campaign_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

            #CampaignLiveCheck
            $current_date = date("Y-m-d");
            $campaign_validation = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->where('campaign_tbl.campaign_status', 1)
                ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();

            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }


            #CampaignZoneCheck
//            if(isset($campaign_validation->campaign_zone) && !empty($campaign_validation->campaign_zone)){
            if($campaign_validation->is_login_required==1){
                if(\Auth::check()){

                    if(isset($campaign_validation->campaign_postcode) && !empty($campaign_validation->campaign_postcode)){

                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->where('campaign_tbl.campaign_postcode','like', "%".\Auth::user()->post_code."%")
                        ->first();

                    }else{
                        $zone_validation = \DB::table('campaign_tbl')
                        ->where('campaign_tbl.id', $campaign_id)
                        ->where('campaign_tbl.campaign_zone','like', "%".\Auth::user()->district."%")
                        ->first();
                    }
                    
                    if(!isset($zone_validation->id)){
                        throw new \Exception('Your zone is not eligible for this Campaign ');
                    }
                }else{
                    return redirect('/survey-login')->with('message','Please login or Registration required to participate this campaign');
                }
            }


            #CampaignTargetCheck
            if (\Auth::check() && isset($campaign_validation->id)) {
                if(\Auth::user()->user_role == 'surveyer'){
                    $total_surveyer_participant = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_surveyer_mobile', '!=', Null)
                        ->count();

                    if ($total_surveyer_participant >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }

                }
                if(\Auth::user()->user_role == 'participate'){
                    $total_valid_participate = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $campaign_id)
                        ->where('campaign_participate_tbl.campaign_participate_mobile', '!=', Null)
                        ->count();

                    if ($total_valid_participate >= $campaign_validation->campaign_target_user){
                        return redirect()->back()->with('message','The campaign participant numbers have been met.');
                    }
                }
            }



            #Checking
            if (\Auth::check()) {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', \Auth::user()->user_mobile)->first();

                if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');

            }else{
                $campaign_participate_anonymous = \Session::getId();
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $campaign_participate_anonymous)->first();
                if (isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');
            }

            #CampaingInfo And CampaignQuestion
            $portal_campaign_info = Cache::remember('portal_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {

                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','=', 1)
                    ->where('campaign_tbl.is_conditional_question','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();

                $all_question = \DB::table('question_tbl')->where('question_campaign_id', $campaign_id)->where('question_status', '1')->orderby('question_position', 'asc')->get();

                $response['all_question'] = $all_question;
                $response['campaign_info'] = $campaign_info;

                return $response;


            });

            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');


            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';

            return view('frontend.pages.survey-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * App Survey Question Page
     * @param $user_id
     * @param $campaign_id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function AppSurveyQuestionPage($user_id,$campaign_id)
    {
        try {

            $campaign_id = base64_decode($campaign_id);

            if (!strpos($campaign_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

            #CampaignLiveCheck
            $current_date = date("Y-m-d");
            $campaign_validation = \DB::table('campaign_tbl')
                ->where('campaign_tbl.id', $campaign_id)
                ->where('campaign_tbl.campaign_status', 1)
                ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();

            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }


            $user_id = base64_decode($user_id);

            if (!strpos($user_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $user_id = explode("_", $user_id)[1];
            }


            //echo "USER: $user_id | campaign_id $campaign_id";


            //echo '<a href="'.url('/app-campaign-question/redirect?message=Survey Compalte').'"> DONE</a>';

            #Checking
            $user_info = User::find($user_id);
            if(!isset($user_info->id))
                throw new \Exception('Invalid user');


            $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', $user_info->user_mobile)->first();

            if (isset($campaign_check->id))
                throw new \Exception('You have already completed the survey');



            #CampaingInfo And CampaignQuestion
            $portal_campaign_info = Cache::remember('portal_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {

                $campaign_info = DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->where('campaign_tbl.is_conditional_question','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();

                $all_question = DB::table('question_tbl')->where('question_campaign_id', $campaign_id)->where('question_status', '1')->orderby('question_position', 'asc')->get();

                $response['all_question'] = $all_question;
                $response['campaign_info'] = $campaign_info;

                return $response;


            });

            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');


            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['user_id'] = $user_id;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';

            return view('frontend.pages.mobile-survey-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/app-campaign-question/redirect?message='.$e->getMessage());
        }

    }

    /**
     * App Survey Question Redirect Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function appSurveyQuestionRedirectPage()
    {
        echo "DONE";
    }

    /**
     * App Survey Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function AppSurveyQuestionSubmit(Request $request)
    {
        try {

            $now = date("Y-m-d H:i:s");

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_answer_type = $request->question_answer_type;
            $all_question_option_answer_type = $request->question_option_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_user_id = $request->user_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;
            $campaign_participate_anonymous = \Session::getId();

            $user_info = User::find($answer_user_id);
            if(!isset($user_info->id))
                throw new \Exception('Invalid user');

            $campaign_check = DB::table('campaign_participate_tbl')->where('participate_campaign_id', $answer_campaign_id)->where('campaign_participate_mobile', $user_info->user_mobile)->first();

            $anonymous = 0;
            if (isset($campaign_check->id))
                $anonymous = 1;

            $participate_info = DB::table('participate_tbl')->where('participate_mobile', $user_info->user_mobile)->first();
            if(!isset($participate_info->id))
                throw new \Exception('Invalid Participate');

            $all_question_answer_data = [];
            $total_earn_points = 0;

            DB::beginTransaction();
            if (count($all_question_id) > 0) {

                foreach ($all_question_id as $key => $question) {

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_' . $question;

                    if (isset($request->$question_answer_array) && count($request->$question_answer_array) > 0) {

                        $total_earn_points = $total_earn_points + $all_question_earn_points[$key];

                        $question_answer_data['answer_campaign_id'] = $answer_campaign_id;
                        $question_answer_data['answer_question_id'] = $question;

                        if ($anonymous == 0)
                            $question_answer_data['answer_participate_mobile'] = $user_info->user_mobile;
                        else
                            $campaign_participate_data['answer_participate_anonymous'] = $campaign_participate_anonymous;


                        $question_answer_data['question_answer_type'] = isset($all_question_answer_type[$key]) ? $all_question_answer_type[$key] : '';
                        $question_answer_data['question_answer_title'] = isset($all_question_answer_title[$key]) ? $all_question_answer_title[$key] : '';

                        $question_answer_data['question_answer_status'] = 0;
                        $question_answer_data['created_at'] = $now;
                        $question_answer_data['updated_at'] = $now;


                        foreach ($request->$question_answer_array as $node => $answer) {

                            if(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='text')){
                                $question_answer_data['question_answer_text_value']= $answer;
                            }elseif(isset($all_question_option_answer_type[$key]) && ($all_question_option_answer_type[$key]=='audio')){
                                $question_answer_data['question_answer_audio_value']= $answer;
                            }else{
                                $temp = explode('_', $answer);
                                $option_key = end($temp);
                                $option_name = 'question_answer_option_' . $option_key;
                                $question_answer_data[$option_name] = isset($temp[0]) ? $temp[0] : '';
                            }


                        }



                        $all_question_answer_data[] = $question_answer_data;
                        $question_answer_submit = QuestionAnswer::insert($question_answer_data);
                        System::EventLogWrite('Insert.QuestionAnswer Table', json_encode($question_answer_data));
                    }

                }
            }


            #AnswerSubmit
            if (count($all_question_answer_data) > 0) {


                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id'] = $answer_campaign_id;
                $campaign_participate_data['participate_campaign_name'] = $answer_campaign_title;
                $campaign_participate_data['campaign_participate_status'] = 1;
                $campaign_participate_data['complete_participation'] = count($all_question_answer_data) == count($all_question_id) ? 1 : 0;
                $campaign_participate_data['participate_prize_amount'] = $total_earn_points;
                $campaign_participate_data['updated_at'] = $now;
                $campaign_participate_data['permission_for_analysis'] = isset($request->permission_for_analysis) && ($request->permission_for_analysis == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at'] = $now;


                if ($anonymous == 0) {

                    $campaign_participate_data['campaign_participate_mobile'] = $user_info->user_mobile;
                    $campaign_participate_data['campaign_participate_occupation'] = $participate_info->participate_occupation;
                    $campaign_participate_data['campaign_participate_age'] = $participate_info->participate_age;
                    $campaign_participate_data['campaign_participate_district'] = $participate_info->participate_district;
                    $campaign_participate_data['campaign_participate_post_code'] = $participate_info->participate_post_code;
                    $campaign_participate_data['campaign_participate_zone'] = $participate_info->participate_zone;
                    $campaign_participate_data['campaign_participate_address'] = $participate_info->participate_address;
                    $campaign_participate_data['disclose_name'] = $request->disclose_name;

                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                    #QuestionPointUpdate
                    $participate_points = ($participate_info->participate_total_earn_points) + ($total_earn_points);
                    $participate_point_update = DB::table('participate_tbl')->where('participate_mobile', $user_info->user_mobile)->update(array('participate_total_earn_points' => $participate_points));

                    System::EventLogWrite('Update.Participate Points', $participate_points);


                } else {

                    $campaign_participate_data['campaign_participate_anonymous'] = $campaign_participate_anonymous;
                    $campaign_participate_data['disclose_name'] = 1;
                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_anonymous' => $campaign_participate_anonymous,
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );

                }

                System::EventLogWrite('Insert.CampaginParticiapte Table', json_encode($campaign_participate_insertOrUpdate));

            }

            #RewardPageCacheRemove
            \Cache::forget('portal_gift_history_' . $user_info->user_mobile);
            \Cache::forget('portal_participate_history_' . $user_info->user_mobile);


            DB::commit();
            return redirect('/app-campaign-question/redirect?message=Successfully completed');


        } catch (\Exception $e) {
            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/app-campaign-question/redirect?message='.$e->getMessage());
        }
    }
}
