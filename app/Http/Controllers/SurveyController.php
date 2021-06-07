<?php

namespace App\Http\Controllers;

use App\Model\CampaignParticipate;
use App\Model\QuestionAnswer;
use App\Model\System;
use Illuminate\Http\Request;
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
    public function surveyQuestionPage($campaign_id)
    {
        try {

            $campaign_id = base64_decode($campaign_id);

            if (!strpos($campaign_id, "_")) {
                return redirect('/404')->with('error_message', 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

            #Checking
            if (\Auth::check()) {
                $campaign_check = CampaignParticipate::where('participate_campaign_id',$campaign_id)->where('campaign_participate_mobile',\Auth::user()->user_mobile)->first();

                if(isset($campaign_check->id))
                    return redirect()->back()->with('errormessage','You have already completed the survey');

            }

            #CampaingInfo And CampaignQuestion
            $portal_campaign_info = Cache::remember('portal_campaign_info_' . $campaign_id, 30, function () use ($campaign_id) {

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
                return redirect('/404')->with('error_message', 'Invalid Campaign2');


            $data['survey_campaign_info'] = $portal_campaign_info;
            $data['campaign_id'] = $campaign_id;
            $data['title_image'] = isset($portal_campaign_info['campaign_info']->campaign_image) ? $portal_campaign_info['campaign_info']->campaign_image : '';
            $data['page_title'] = 'Surveylancer wants to know your opinion';

            return view('frontend.pages.survey-question', $data);

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);

            return redirect('/404')->with('error_message', $message);
        }

    }

    /**
     * Anonymous Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyQuestionSubmitForAnonymous(Request $request)
    {
        try {

            $now = date("Y-m-d H:is:s");

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_answer_type = $request->question_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;
            $campaign_participate_anonymous = System::DeviceMacAddress();

            $campaign_check = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_anonymous',$campaign_participate_anonymous)->first();


            if(isset($campaign_check->id)){
                \Session::flush('errormessage','You Have already participate');
                 return -1;
            }




            $all_question_answer_data = [];
            $total_earn_points =0;
            if(count($all_question_id)>0){

                foreach ($all_question_id as $key => $question ){

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_'.$question;

                    if(isset($request->$question_answer_array)&& count($request->$question_answer_array)>0){

                        $total_earn_points = $total_earn_points+$all_question_earn_points[$key];

                        $question_answer_data['answer_campaign_id']=$answer_campaign_id;
                        $question_answer_data['answer_question_id']=$question;
                        $question_answer_data['answer_participate_anonymous']=$campaign_participate_anonymous; #new
                        $question_answer_data['question_answer_type']=isset($all_question_answer_type[$key])?$all_question_answer_type[$key]:'';
                        $question_answer_data['question_answer_title']= isset($all_question_answer_title[$key])?$all_question_answer_title[$key]:'';

                        $question_answer_data['question_answer_status']=0;
                        $question_answer_data['updated_at']=$now;

                        foreach ($request->$question_answer_array as $node => $answer){
                            $temp = explode('_',$answer);
                            $option_key= end($temp);
                            $option_name = 'question_answer_option_'.$option_key;
                            $question_answer_data[$option_name]= isset($temp[0])?$temp[0]:'';
                        }

                        $all_question_answer_data[]= $question_answer_data;
                    }

                }
            }

            #AnswerSubmit
            if(count($all_question_answer_data)>0){

                $question_answer_submit = QuestionAnswer::insert($all_question_answer_data);
                System::EventLogWrite('Insert.QuestionAnswer Table',json_encode($question_answer_submit));

                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                $campaign_participate_data['participate_campaign_name']=$answer_campaign_title;
                $campaign_participate_data['campaign_participate_anonymous']=$campaign_participate_anonymous;
                $campaign_participate_data['disclose_name']=1;
                $campaign_participate_data['campaign_participate_status']=1;
                $campaign_participate_data['complete_participation']=count($all_question_answer_data)==count($all_question_id)?1:0;
                $campaign_participate_data['participate_prize_amount']=$total_earn_points;
                $campaign_participate_data['updated_at']=$now;
                $campaign_participate_data['permission_for_analysis']= isset($request->permission_for_analysis) && ($request->permission_for_analysis == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at']=$now;
                $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                    [
                        'campaign_participate_anonymous' => $campaign_participate_anonymous,
                        'participate_campaign_id' => $answer_campaign_id,
                    ],
                    $campaign_participate_data
                );
                System::EventLogWrite('Insert.CampaginParticiapte Table',json_encode($campaign_participate_insertOrUpdate));
            }

            \Session::flush('success','Successfully completed');
            return 1;


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            \Session::flush('errormessage','Something wrong happened');
            return 0;
        }
    }

    /**
     * Participate Question Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyQuestionSubmitForParticipate(Request $request)
    {
        try {

            $now = date("Y-m-d H:is:s");

            $all_question_id = $request->answer_question_id;
            $all_question_answer_title = $request->question_answer_title;
            $all_question_answer_type = $request->question_answer_type;
            $answer_campaign_id = $request->campaign_id;
            $answer_campaign_title = $request->campaign_title;
            $all_question_earn_points = $request->question_points;
            $campaign_participate_anonymous = System::DeviceMacAddress();

            $campaign_check = \DB::table('campaign_participate_tbl')->where('participate_campaign_id',$answer_campaign_id)->where('campaign_participate_mobile',\Auth::user()->user_mobile)->first();

            $anonymous=0;
            if(isset($campaign_check->id))
                $anonymous=1;

            $participate_info = \DB::table('participate_tbl')->where('participate_mobile',\Auth::user()->user_mobile)->first();

            $all_question_answer_data = [];
            $total_earn_points =0;
            if(count($all_question_id)>0){

                foreach ($all_question_id as $key => $question ){

                    $question_answer_data = [];
                    #GetAnswerOption
                    $question_answer_array = 'question_'.$question;

                    if(isset($request->$question_answer_array)&& count($request->$question_answer_array)>0){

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

                        foreach ($request->$question_answer_array as $node => $answer){
                            $temp = explode('_',$answer);
                            $option_key= end($temp);
                            $option_name = 'question_answer_option_'.$option_key;
                            $question_answer_data[$option_name]= isset($temp[0])?$temp[0]:'';
                        }

                        $all_question_answer_data[]= $question_answer_data;
                    }

                }
            }

            #AnswerSubmit
            if(count($all_question_answer_data)>0){

                $question_answer_submit = QuestionAnswer::insert($all_question_answer_data);
                System::EventLogWrite('Insert.QuestionAnswer Table',json_encode($question_answer_submit));

                #CampaingParticaipateInsert
                $campaign_participate_data['participate_campaign_id']=$answer_campaign_id;
                $campaign_participate_data['participate_campaign_name']=$answer_campaign_title;
                $campaign_participate_data['campaign_participate_status']=1;
                $campaign_participate_data['complete_participation']=count($all_question_answer_data)==count($all_question_id)?1:0;
                $campaign_participate_data['participate_prize_amount']=$total_earn_points;
                $campaign_participate_data['updated_at']=$now;
                $campaign_participate_data['permission_for_analysis']= isset($request->permission_for_analysis) && ($request->permission_for_analysis == 'yes') ? 1 : 0;
                $campaign_participate_data['created_at']=$now;



                if($anonymous==0){

                    $campaign_participate_data['campaign_participate_mobile']=\Auth::user()->user_mobile;
                    $campaign_participate_data['campaign_participate_occupation']=$participate_info->participate_occupation;
                    $campaign_participate_data['campaign_participate_age']=$participate_info->participate_age;
                    $campaign_participate_data['campaign_participate_district']=$participate_info->participate_district;
                    $campaign_participate_data['campaign_participate_post_code']=$participate_info->participate_post_code;
                    $campaign_participate_data['campaign_participate_zone']=$participate_info->participate_zone;
                    $campaign_participate_data['campaign_participate_address']=$participate_info->participate_address;
                    $campaign_participate_data['disclose_name']=$request->disclose_name;

                    $campaign_participate_insertOrUpdate = CampaignParticipate::updateOrCreate(
                        [
                            'campaign_participate_mobile' => $campaign_participate_data['campaign_participate_mobile'],
                            'participate_campaign_id' => $answer_campaign_id,
                        ],
                        $campaign_participate_data
                    );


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


            return redirect('/profile')->with('success',"Successfully completed");


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/profile')->with('errormessage','Something wrong happened');
        }
    }


    /**
     * Question Answer Received
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyQuestionAnswerReceived(Request $request)
    {
        try {

            $now = date("Y-m-d H:is:s");
            $received_data = $request->all();
            Session::put('survey_question_received',$received_data);
            System::EventLogWrite('Insert.SessionLog',json_encode($received_data));
            return 1;

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            \Session::flush('errormessage','Something wrong happened');
            return 0;
        }
    }
}
