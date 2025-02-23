<?php

namespace App\Http\Controllers;

use App\User;
use App\Model\Gift;
use App\Model\Common;
use App\Model\System;
use App\Model\Category;
use App\Model\Surveyer;
use App\Model\CampaignFlow;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Model\QuestionAnswer;
use App\Model\SurveyerAssign;
use App\Model\CampaignParticipate;
use Illuminate\Support\Facades\DB;
use App\Model\ParticipateJoinPoint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class SurveyControllerV2 extends Controller
{
    public function __construct(Request $request)
    {

        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

   /**
     * Survey List Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

     public function surveyListPage(Request $request)
     {
 
             #CategoryListWithCount
             $current_date = date("Y-m-d"); 
             
             $survey_category_list_with_count_cache_key = \Auth::check()? 'survey_category_list_with_count_'.\Auth::user()->user_role:'survey_category_list_with_count';
             $survey_category_list_with_count = Cache::remember($survey_category_list_with_count_cache_key, 30, function () use ($current_date){
                 //$current_date = date("Y-m-d");
                 $category_list = Category::where('category_tbl.category_status', 1)
                     ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                     ->Where(function ($query) use ($current_date) {
                         $query->where('campaign_tbl.campaign_status', 1)
                             ->where('campaign_tbl.is_kiosk', 0)
                             ->where('campaign_tbl.is_hidden_campaign','!=', 1);
                             //->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                             //->whereDate('campaign_tbl.campaign_end_date','>=', $current_date);
                         if (\Auth::check()){
                             if ( \Auth::user()->user_role == 'surveyer'){
                                 $query->wherein('campaign_tbl.campaign_for', ['surveyer','both']);
                             }
                         }
                         if (\Auth::check()){
                             if ( \Auth::user()->user_role == 'participate'){
                                 $query->wherein('campaign_tbl.campaign_for', ['individual','both']);
                             }
                         }
                         /*->where('campaign_target_user','<=', function($query)
                             {
                                 $query->select(DB::raw(1))
                                     ->from('campaign_participate_tbl')
                                     ->whereRaw('campaign_tbl.id = campaign_participate_tbl.participate_campaign_id')
                             });*/
                     })
                     ->select(\DB::raw('COUNT(campaign_tbl.id) as total_active_campaign'), 'category_tbl.id as category_id', 'category_tbl.category_name', 'category_tbl.category_image')
                     ->groupBy('category_tbl.id')
                     ->get();
                 return $category_list;
 
             });
 
 
             #CampaignVisited
             $is_visited = [];
             if (\Auth::check()) {
                 $is_visited = CampaignParticipate::where('campaign_participate_mobile', \Auth::user()->user_mobile)
                     ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                     ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                     ->orderBy('campaign_participate_tbl.id', 'DESC')
                     ->pluck('campaign_tbl.id AS campaign_id');
             }
 
 
             #CampaignListBYCategory
             $categoryName = $request->category_name;
 
            //  if (empty($categoryName)) {
            //      $categoryName = isset($survey_category_list_with_count[0]->category_name) ? $survey_category_list_with_count[0]->category_name : '';
            //  }
 
            $survey_category_campaign_cache_key = \Auth::check()? 'survey_category_campaign_'.\Auth::user()->user_role:'survey_category_campaign';
 
             $survey_category_campaign = Cache::remember($survey_category_campaign_cache_key, 30, function () use ($current_date) {
  
                 $campaign_list = Category::leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                     ->Where(function ($query) use ($current_date) {
                         $query->where('campaign_tbl.campaign_status', 1)
                             ->where('campaign_tbl.is_kiosk', 0)
                             ->where('campaign_tbl.is_hidden_campaign','!=', 1);
                             //->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                             //->whereDate('campaign_tbl.campaign_end_date','>=', $current_date);
                         if (\Auth::check()){
                             if ( \Auth::user()->user_role == 'surveyer'){
                                 $query->wherein('campaign_tbl.campaign_for', ['surveyer','both']);
                             }
                         }
                         if (\Auth::check()){
                             if ( \Auth::user()->user_role == 'participate'){
                                 $query->wherein('campaign_tbl.campaign_for', ['individual','both']);
                             }
                         }
                             
                     })
                     ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.is_conditional_question')
                     ->orderBy('campaign_tbl.id', 'DESC')
 //                    ->toSql();
                     ->get();
 
                     //dd($campaign_list);
                 return $campaign_list;
 
             });
 
 //            return $campaign_list;
 
             #SurveyAssignTaskList
             if(\Auth::check() && \Auth::user()->user_role=='surveyer')
                 $data['task_assign'] = SurveyerAssign::getSurveyerTaskAssignList(\Auth::user()->user_mobile);
 
             $data['categoryName'] = $categoryName;
             $data['is_visited'] = $is_visited;
             $data['all_category'] = $survey_category_list_with_count;
             $data['categoryContents'] = $survey_category_campaign;
             $data['page_title'] = $this->page_title;
 
 
             //return view('frontend.pages.survey', $data);
             return view('frontend.pages.survey-v2.survey-v2', $data);
 
 
     }

    /**
     * Survey Constrain Question Page
     * @param campaing_id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyCampaignQuestionPage($campaign_id)
    {
        try {

            #ClearAll Preve question Session
            if (session()->has('campaign_all_question_answer_data')) {
                session()->forget('campaign_all_question_answer_data');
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
                //->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();


            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }

            #CampaignFlowExits
            $campaign_flow_exits = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)->first();
            if (!isset($campaign_flow_exits->id)) {
                throw new \Exception( 'The campaign design not completed.');
            }

            #ParticipatationCheck
            if (\Auth::check()) {
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_mobile', \Auth::user()->user_mobile)->first();
                if(isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');

            }else{
                $campaign_participate_anonymous = \Session::getId();
                $campaign_check = CampaignParticipate::where('participate_campaign_id', $campaign_id)->where('campaign_participate_anonymous', $campaign_participate_anonymous)->first();
                if(isset($campaign_check->id))
                    throw new \Exception('You have already completed the survey');
            }

            #CampaingZoneChecking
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

            
            #CampaingInfo
            $portal_campaign_info = Cache::remember('portal_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();
                $response['campaign_info'] = $campaign_info;
                
                return $response;

            });
            
            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');

            #GetSessionProcessData
            if(Session::has('campaign_all_question_answer_data')){
                $all_question_answer_data = Session::get('campaign_all_question_answer_data');
                System::CustomLogWritter('campaign_survey', 'constraint_question_answwer_sessoion', json_encode($all_question_answer_data));
            }else $all_question_answer_data=[];

          //print_r($all_question_answer_data);

            $is_complete=0;
            $is_last = 0;

            #CampaignLevelQuestion
            $app_level_questions = Cache::remember('app_campaign_level_' . $campaign_id, 30, function () use ($campaign_id) {

                $questionIds = CampaignFlow::selectRaw('MIN(conditional_question_id) as conditional_question_id, conditional_question_level')
                    ->where('conditional_question_campaign_id', $campaign_id)
                    ->where('conditional_question_branch', 0)
                    ->groupBy('conditional_question_level')
                    ->orderBy('conditional_question_level', 'asc')
                    ->pluck('conditional_question_id');

                return $questionIds;
            });

            $campaign_level = count($app_level_questions);
            $data['total_question'] = $campaign_level;

            
             #CampaignQuestionCheck
             if (count($all_question_answer_data) > 0) {

                #LastQuestionAnswer
                $last_question_array= end($all_question_answer_data);
                $last_answer_campaign_id = isset($last_question_array['answer_campaign_id']) ?$last_question_array['answer_campaign_id'] : '';
                $last_answer_question_id = isset($last_question_array['answer_question_id']) ?$last_question_array['answer_question_id'] : '';
                
            
                if($last_question_array['question_answer_type']=='text' || $last_question_array['question_answer_type']=='audio'){
                    #FindNextCondtionQuestionProcess
                    $last_flow_ans = CampaignFlow::find($last_question_array['answer_flow_id']);

                    if(!isset($last_flow_ans->id))
                        throw new \Exception('Last question Flow missing');

                    //Next Level
                    $jump_question = -1;


                }else{
                    $last_answer_question_option = isset($last_question_array['question_answer_option_key']) ?$last_question_array['question_answer_option_key'] : '';
                    //dd($last_question_array);
                    if (empty($last_answer_question_option))
                        throw new \Exception('Last question answer missing');

                    if (!isset($last_question_array['answer_flow_id']))
                        throw new \Exception('Last question flow missing');

                    $colum_option = 'question_for_option_'.$last_answer_question_option;

                    #FindNextCondtionQuestionProcess
                    $last_flow_ans = CampaignFlow::find($last_question_array['answer_flow_id']);

                    if(!isset($last_flow_ans->id))
                        throw new \Exception('Last question Flow missing');

                    //brach_option_check
                    $jump_question = $last_flow_ans->$colum_option;
                }
                
                

                if ($jump_question == -1) { //no jump & goto next level


                    $current_level = $last_flow_ans->conditional_question_level + 1;

                    $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                        ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                        ->select([
                            'campaign_flow_question_tbl.id as flow_id',
                            'qd.*',

                        ])
                        ->where('campaign_flow_question_tbl.conditional_question_level', $current_level)
                        ->where('campaign_flow_question_tbl.conditional_question_branch', 0)
                        ->orderBy('conditional_question_level', 'asc')
                        ->orderBy('conditional_question_branch', 'asc')
                        ->take(1)
                        ->get();

                    if (!isset($survey_question_info[0]->id))
                        throw new \Exception('Campaign Flow Question missing');

                    #PositionSet
                    $get_floq_pos = CampaignFlow::find($survey_question_info[0]->flow_id);
                    $survey_question_info[0]->question_position = $get_floq_pos->conditional_question_level;

                    //$data['question'] = $survey_question_info;

                } else { //level next question with option
                    $colum_number = $last_answer_question_option;
                    $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                        ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                        ->select([
                            'campaign_flow_question_tbl.id as flow_id',
                            'qd.*',

                        ])
                        ->where('conditional_question_parent_id', $last_flow_ans->conditional_question_id)
                        ->where('conditional_question_child', $colum_number)

                        ->orderBy('conditional_question_level', 'asc')
                        ->orderBy('conditional_question_branch', 'asc')
                        ->take(1)
                        ->get();

                    if (!isset($survey_question_info[0]->id))
                        throw new \Exception('Campaign Flow Question missing');

                    #PositionSet
                    $get_floq_pos = CampaignFlow::find($survey_question_info[0]->flow_id);
                    $survey_question_info[0]->question_position = $get_floq_pos->conditional_question_level.".".$get_floq_pos->conditional_question_branch;

                    //$data['question'] = $survey_question_info;
                }


            } else {
                //$current_level=1;
                //First Fetch the question based on the level and branch
                $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                    ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                    ->select([
                        'campaign_flow_question_tbl.id as flow_id',
                        'qd.*',

                    ])
                    ->orderBy('conditional_question_level', 'asc')
                    ->orderBy('conditional_question_branch', 'asc')
                    ->take(1)
                    ->get();

                if (!isset($survey_question_info[0]->id))
                    throw new \Exception('Campaign Flow Question missing');

                #PositionSet
                $get_floq_pos = CampaignFlow::find($survey_question_info[0]->flow_id);
                $survey_question_info[0]->question_position = $get_floq_pos->conditional_question_level;

            }
           
            #LastQuestionCheck
            $current_flow_question = CampaignFlow::find($survey_question_info[0]->flow_id);

            if ($current_flow_question->conditional_question_level == $campaign_level) { //last level
                $next_flow_question = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                    ->where('conditional_question_parent_id', $current_flow_question->conditional_question_id)->first();

                if (!isset($next_flow_question->id)) {
                    $is_last = 1;
                }
            }
                
            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['is_complete'] = $is_complete;
            $data['is_last'] = $is_last;
            $data['total_campaign'] = $campaign_level;
            $data['answer_campaign'] = $survey_question_info[0]->question_position;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';
            $data['survey_campaign_info']['all_question'] = $survey_question_info;

       
            return view('frontend.pages.survey-v2.survey-constraint-question', $data);

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }

    }

    /**
     * survey Campaign Answer Process
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyCampaignAnswerProcess (Request $request)
    {
        try {
         
            $now = date("Y-m-d H:i:s");
            $all_question_id = $request->answer_question_id;
            $is_last = $request->is_last;
            $all_answer_flow_id = $request->answer_flow_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_type = $request->question_type;
            //$all_question_answer_type = $request->question_answer_type;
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
            if(Session::has('campaign_all_question_answer_data')){
                $all_question_answer_data = Session::get('campaign_all_question_answer_data');
                System::CustomLogWritter('campaign_survey', 'constraint_question_answwer_sessoion', json_encode($all_question_answer_data));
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
                        $question_answer_data['answer_flow_id'] = isset($all_answer_flow_id[$key]) ? $all_answer_flow_id[$key] : '';
                        $question_answer_data['answer_question_id'] = $question;
                        $question_answer_data['answer_participate_anonymous'] = $campaign_participate_anonymous; #new
                        $question_answer_data['question_type'] = isset($all_question_type[$key]) ? $all_question_type[$key] : '';
                        $question_answer_data['question_answer_type'] = isset($all_question_option_answer_type[$key]) ? $all_question_option_answer_type[$key] : '';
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
                            $all_question_answer_data[] = $question_answer_data; //for multi question
                        }

                        //dd($all_question_answer_data);
                        #SessionStoredQuestionAnswer
                        Session::put('campaign_all_question_answer_data', $all_question_answer_data);
                        System::CustomLogWritter('campaign_survey', 'constraint_question_answwer_log', json_encode($question_answer_data));

                        #LastQuestionChecking
                        if($is_last==1){
                     
                            $data['campaign_id'] = $answer_campaign_id;
                            $data['is_complete'] = 1;
                            return view('frontend.pages.survey-v2.survey-ajax-constraint-question', $data);

                        }else{
                            #QuestionAvailable
                            $campaign_con_question = $this->ajaxCampaignSingleQuestion($campaign_id);

                            return $campaign_con_question;
                        }
                        

                    }else throw new \Exception('Please Answer the given question');
                }

            }else  throw new \Exception('Question Info missing');

        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('surveyCampaignQuestion',$campaign_id)->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Constraint Answer Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */


     private function ajaxCampaignSingleQuestion($campaign_id){
        try{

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
                //->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                ->first();

            if (!isset($campaign_validation->id)) {
                throw new \Exception( 'The campaign has been concluded.');
            }

            #CampaignFlowExits
            $campaign_flow_exits = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)->first();
            if (!isset($campaign_flow_exits->id)) {
                throw new \Exception( 'The campaign design not completed.');
            }


            #CampaingZoneChecking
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





            #ParticipatationCheck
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


            #CampaingInfo
            $portal_campaign_info = Cache::remember('portal_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {
                $campaign_info = \DB::table('campaign_tbl')
                    ->where('campaign_tbl.id', $campaign_id)
                    ->where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.*', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->first();
                $response['campaign_info'] = $campaign_info;
                
                return $response;

            });
            
            if (!isset($portal_campaign_info['campaign_info']->id))
                throw new \Exception('Invalid Campaign');

            #GetSessionProcessData
            if(Session::has('campaign_all_question_answer_data')){
                $all_question_answer_data = Session::get('campaign_all_question_answer_data');
                System::CustomLogWritter('campaign_survey', 'constraint_question_answwer_sessoion', json_encode($all_question_answer_data));
            }else $all_question_answer_data=[];

            //dd($all_question_answer_data);

            $is_complete=0;
            $is_last = 0;
            #CampaignLevelQuestion
            $app_level_questions = Cache::remember('app_campaign_level_' . $campaign_id, 30, function () use ($campaign_id) {

                $questionIds = CampaignFlow::selectRaw('MIN(conditional_question_id) as conditional_question_id, conditional_question_level')
                    ->where('conditional_question_campaign_id', $campaign_id)
                    ->where('conditional_question_branch', 0)
                    ->groupBy('conditional_question_level')
                    ->orderBy('conditional_question_level', 'asc')
                    ->pluck('conditional_question_id');

                return $questionIds;
            });

            $campaign_level = count($app_level_questions);
            $data['total_question'] = $campaign_level;
        
            #CampaignQuestionCheck
            if (count($all_question_answer_data) > 0) {

                #LastQuestionAnswer
                $last_question_array= end($all_question_answer_data);
                $last_answer_campaign_id = isset($last_question_array['answer_campaign_id']) ?$last_question_array['answer_campaign_id'] : '';
                $last_answer_question_id = isset($last_question_array['answer_question_id']) ?$last_question_array['answer_question_id'] : '';
                

                if($last_question_array['question_answer_type']=='text' || $last_question_array['question_answer_type']=='audio'){
                    #FindNextCondtionQuestionProcess
                    $last_flow_ans = CampaignFlow::find($last_question_array['answer_flow_id']);

                    if(!isset($last_flow_ans->id))
                        throw new \Exception('Last question Flow missing');

                    //Next Level
                    $jump_question = -1;


                }else{
                    $last_answer_question_option = isset($last_question_array['question_answer_option_key']) ?$last_question_array['question_answer_option_key'] : '';
                    //dd($last_question_array);
                    if (empty($last_answer_question_option))
                        throw new \Exception('Last question answer missing');

                    if (!isset($last_question_array['answer_flow_id']))
                        throw new \Exception('Last question flow missing');

                    $colum_option = 'question_for_option_'.$last_answer_question_option;

                    #FindNextCondtionQuestionProcess
                    $last_flow_ans = CampaignFlow::find($last_question_array['answer_flow_id']);

                    if(!isset($last_flow_ans->id))
                        throw new \Exception('Last question Flow missing');

                    //brach_option_check
                    $jump_question = $last_flow_ans->$colum_option;
                }
                
                /*$last_answer_question_option = isset($last_question_array['question_answer_option_key']) ?$last_question_array['question_answer_option_key'] : '';
                
                if (empty($last_answer_question_option))
                    throw new \Exception('Last question answer missing');

                if (!isset($last_question_array['answer_flow_id']))
                    throw new \Exception('Last question flow missing');

                $colum_option = 'question_for_option_'.$last_answer_question_option;
                $colum_number = $last_answer_question_option;
                

                #FindNextCondtionQuestionProcess
                $last_flow_ans = CampaignFlow::find($last_question_array['answer_flow_id']);

                

                if(!isset($last_flow_ans->id))
                    throw new \Exception('Last question Flow missing');

                //brach_option_check
                $jump_question = $last_flow_ans->$colum_option;
                */

                if ($jump_question == -1) { //no jump & goto next level


                    $current_level = $last_flow_ans->conditional_question_level + 1;

                    $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                        ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                        ->select([
                            'campaign_flow_question_tbl.id as flow_id',
                            'qd.*',

                        ])
                        ->where('campaign_flow_question_tbl.conditional_question_level', $current_level)
                        ->where('campaign_flow_question_tbl.conditional_question_branch', 0)
                        ->orderBy('conditional_question_level', 'asc')
                        ->orderBy('conditional_question_branch', 'asc')
                        ->take(1)
                        ->get();

                    if (!isset($survey_question_info[0]->id))
                        throw new \Exception('Campaign Flow Question missing');

                    #PositionSet
                    $get_floq_pos = CampaignFlow::find($survey_question_info[0]->flow_id);
                    $survey_question_info[0]->question_position = $get_floq_pos->conditional_question_level;

                    //$data['question'] = $survey_question_info;

                } else { //level next question with option
                    $colum_number = $last_answer_question_option;
                    $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                        ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                        ->select([
                            'campaign_flow_question_tbl.id as flow_id',
                            'qd.*',

                        ])
                        ->where('conditional_question_parent_id', $last_flow_ans->conditional_question_id)
                        ->where('conditional_question_child', $colum_number)

                        ->orderBy('conditional_question_level', 'asc')
                        ->orderBy('conditional_question_branch', 'asc')
                        ->take(1)
                        ->get();

                        //dd($survey_question_info);

                    if (!isset($survey_question_info[0]->id))
                        throw new \Exception('Campaign Flow Question missing');

                    #PositionSet
                    $get_floq_pos = CampaignFlow::find($survey_question_info[0]->flow_id);
                    $survey_question_info[0]->question_position = $get_floq_pos->conditional_question_level.".".$get_floq_pos->conditional_question_branch;
                    //$data['question'] = $survey_question_info;
                }

            } else {
                //$current_level=1;
                //First Fetch the question based on the level and branch
                $survey_question_info = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                    ->leftJoin('question_tbl as qd', 'campaign_flow_question_tbl.conditional_question_id', '=', 'qd.id')
                    ->select([
                        'campaign_flow_question_tbl.id as flow_id',
                        'qd.*',

                    ])
                    ->orderBy('conditional_question_level', 'asc')
                    ->orderBy('conditional_question_branch', 'asc')
                    ->take(1)
                    ->get();

                if (!isset($survey_question_info[0]->id))
                    throw new \Exception('Campaign Flow Question missing');

                #PositionSet
                $get_floq_pos = CampaignFlow::find($survey_question_info[0]->flow_id);
                $survey_question_info[0]->question_position = $get_floq_pos->conditional_question_level;

            }

            #LastQuestionCheck
            $current_flow_question = CampaignFlow::find($survey_question_info[0]->flow_id);

            if ($current_flow_question->conditional_question_level == $campaign_level) { //last level
                $next_flow_question = CampaignFlow::where('conditional_question_campaign_id', $campaign_id)
                    ->where('conditional_question_parent_id', $current_flow_question->conditional_question_id)->first();

                if (!isset($next_flow_question->id)) {
                    $is_last = 1;
                }
            }
            
            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['is_complete'] = $is_complete;
            $data['is_last'] = $is_last;
            $data['total_campaign'] = $campaign_level;
            $data['answer_campaign'] = $survey_question_info[0]->question_position;
            // $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            // $data['page_title'] = 'Surveylancer wants to know your opinion';
            $data['survey_campaign_info']['all_question'] = $survey_question_info;

            return view('frontend.pages.survey-v2.survey-ajax-constraint-question', $data);


        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }
     }




    public function surveyCampaignQuestionAnswerSubmit (Request $request)
    {
        try {

            $now = date("Y-m-d H:i:s");
            #SessionCheckAnd AnswerInitalize
            if(Session::has('campaign_all_question_answer_data')){
                $all_question_answer_data = Session::get('campaign_all_question_answer_data');
                
                System::CustomLogWritter('campaign_survey', 'constraint_question_answwer_sessoion_submit', json_encode($all_question_answer_data));
            }else{
                $all_question_answer_data = [];
            }

            if(count($all_question_answer_data)>0){

                $answer_submit =CampaignParticipate::getCampaignSessionSubmitQuestionAnswer($all_question_answer_data);
                Session::forget('campaign_all_question_answer_data');

                if($answer_submit=1)
                    return redirect('/survey')->with('message', 'Survey successfully completed');
                else  return redirect('/survey')->with('errormessage', 'Somethign wrong happened!');

            }else return redirect('/survey')->with('message', 'Survey completed!');


        }catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/survey')->with('errormessage', $e->getMessage());
        }
    }

   
}
