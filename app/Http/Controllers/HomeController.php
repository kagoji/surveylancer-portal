<?php

namespace App\Http\Controllers;

use App\Model\CampaignParticipate;
use App\Model\Campaign;
use App\Model\Common;
use App\Model\CurlApiSystem;
use App\Model\Gift;
use App\Model\News;
use App\Model\SurveyerAssign;
use App\Model\System;
use App\Model\Category;
use App\Model\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __construct(Request $request)
    {

        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     *  HomePage
     *
     * @param  [string] BearerToken
     * @return [string] profile
     */
    public function homePage(Request $request)
    {
        try {

            #CategoryInfo
            $get_category_info = Cache::remember('home_category_info', 30, function () {
                $category_info = Category::where('category_status', '1')->get();
                return $category_info;
            });
            $data['datas_getCategoryInfo'] = $get_category_info;

            #START SLIDER
            $current_date = date("Y-m-d"); //25-11-2024/KF
            $get_top_slider_info = Cache::remember('home_top_slider_info', 30, function () use($current_date){

                //$current_date = date("Y-m-d");
                $all_content = Campaign::where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                    ->where('campaign_tbl.is_kiosk', 0)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                    ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_image', 'category_tbl.id', 'category_tbl.category_name','campaign_tbl.is_conditional_question')
                    ->orderBy('campaign_tbl.id', 'DESC')
                    ->take(5)
                    ->get();


                return $all_content;
            });
            $data['top_slider'] = $get_top_slider_info;

            #DataSlider
            $home_campaign_slider_detail = Cache::remember('home_campaign_slider_detail', 30, function () use($current_date){
                //$current_date = date("Y-m-d");
                $all_content = Campaign::where('campaign_status', 1)
                    ->where('campaign_tbl.is_kiosk', 0)
                    ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                    ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                    ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date)
                    ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                    ->select('id AS campaign_id', 'campaign_category', 'campaign_title', 'campaign_name', 'campaign_requester_name', 'campaign_start_date', 'campaign_end_date', 'campaign_image', 'campaign_description', 'campaign_target_user', 'campaign_for', 'campaign_status','campaign_tbl.is_conditional_question')
                    ->orderBy('id', 'DESC')->get();
                //$all_zone= Zone::where('zone_status',1)->get();
                //$all_district= Common::AllDistrict();

                $response["campaign_info"] = $all_content;
                // $response["zone_info"]=$all_zone;
                //$response["district_info"]=$all_district;

                return $response;
            });


            $data['datas_slider'] = $home_campaign_slider_detail;


            #NewsInfo
            $get_news_info = Cache::remember('home_news_info', 30, function () {
                $all_content = News::getAllContent();
                $response["news_info"] = $all_content;
                return $response;
            });
            $data['datas_news'] = $get_news_info;

            #END NEWS

            #slider info

            $all_slider= \App\Model\Slider::getAllSliderContent();

            $data['all_sliders'] = $all_slider;

            #end slider info

            #CampaignVisited
            $is_visited = [];
            if (\Auth::check()) {
                $is_visited = CampaignParticipate::where('campaign_participate_mobile', \Auth::user()->user_mobile)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->orderBy('campaign_participate_tbl.id', 'DESC')
                    ->pluck('campaign_tbl.id AS campaign_id');
            }

            $data['is_visited'] = $is_visited;
            $data['headerActive'] = 'homeActive';
            $data['page_title'] = $this->page_title;



//            echo '<pre>';
//            print_r($all_slider);exit;

            //return view('home', $data);
            return view('frontend.pages.survey-v2.home', $data);


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }

    /**
     * Survey List Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function surveyListPage(Request $request)
    {


            #CategoryListWithCount
            $current_date = date("Y-m-d"); //25-11-2024/KF
            $survey_category_list_with_count = Cache::remember('survey_category_list_with_count', 30, function () use ($current_date){
                //$current_date = date("Y-m-d");
                $category_list = Category::where('category_tbl.category_status', 1)
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) use ($current_date) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                            ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                            ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date);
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

            if (empty($categoryName)) {
                $categoryName = isset($survey_category_list_with_count[0]->category_name) ? $survey_category_list_with_count[0]->category_name : '';
            }



            $survey_category_campaign = Cache::remember('survey_category_campaign_' . $categoryName, 30, function () use ($categoryName,$current_date) {
                //$current_date = date("Y-m-d");
                /*$campaign_list = Category::where('category_tbl.category_name', 'LIKE', '%' . $categoryName . '%')
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                            ->where('campaign_tbl.is_kiosk', '!=', '1')
                            ->where('campaign_tbl.is_hidden_campaign','!=', 1);
                    })
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id','campaign_tbl.is_conditional_question')
                    ->orderBy('campaign_tbl.id', 'DESC')
                    ->get();*/

                   

                $campaign_list = Category::where('category_tbl.category_name', 'LIKE', '%' . $categoryName . '%')
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) use ($current_date) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.is_kiosk', 0)
                            ->where('campaign_tbl.is_hidden_campaign','!=', 1)
                            ->whereDate('campaign_tbl.campaign_start_date','<=', $current_date)
                            ->whereDate('campaign_tbl.campaign_end_date','>=', $current_date);
                        if (\Auth::check()){
                            if ( \Auth::user()->user_role == 'surveyer'){
                                $query->wherein('campaign_tbl.campaign_for', ['surveyer','both']);
                            }
                        }
                        if (\Auth::check()){
                            if ( \Auth::user()->user_role == 'participate'){
                                $query->wherein('campaign_tbl.campaign_for', ['surveyer','both']);
                            }
                        }
                            /*->where('campaign_target_user','<=', function($query)
                            {
                                $query->select(DB::raw(1))
                                    ->from('campaign_participate_tbl')
                                    ->whereRaw('campaign_tbl.id = campaign_participate_tbl.participate_campaign_id')
                            });*/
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
            return view('frontend.pages.survey-v2.survey', $data);


    }

    /**
     * News Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function newsPage()
    {
        try {

            $page = isset($_REQUEST['page']) && !empty($_REQUEST['page']) ? $_REQUEST['page'] : 1;

            $get_news_info = Cache::remember('home_news_list_' . $page, 30, function () {

                $all_news_data = News::orderBy('updated_at', 'DESC')->where('news_status',1)->paginate(9);
                $all_news_data->setPath(url('/news'));
                $pagination = $all_news_data->render();
                $response['perPage'] = $all_news_data->perPage();
                $response['pagination'] = $pagination;
                $response['news_info'] = $all_news_data;

                return $response;
            });

            $data['result_news'] = $get_news_info;
            $data['page_title'] = $this->page_title;

            return view('frontend.pages.news', $data);


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }

    }

    /**
     * How To Learn Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function howToLearnPage()
    {
        try {

            $data['page_title'] = $this->page_title;
            return view('frontend.pages.todo', $data);
        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }

    }


    /**
     * About Us Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function aboutUsPage()
    {
        try {

            $data['page_title'] = $this->page_title;
            return view('frontend.pages.about_us', $data);
        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }

        /**
     * Our Service Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function ourServicePage()
    {
        try {

            $data['page_title'] = $this->page_title;
            return view('frontend.pages.our_service', $data);
        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }

    /**
     * Privacy Policy Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function privacyPolicyPage()
    {
        try {

            $data['page_title'] = $this->page_title;
            return view('frontend.pages.privacy-policy', $data);
        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }

    }

    /**
     * Reward Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function rewardPage()
    {
        try {


            #RewardInfo
            $portal_gift_info = Cache::remember('portal_gift_info', 30, function () {

                $all_content= Gift::where('gift_status',1)
                    ->where('gift_campaign_id', NULL)
                    ->select('id AS gift_id','gift_name','gift_points','gift_amount','gift_image','gift_details','gift_get')
                    ->orderBy('id','DESC')
                    ->get();
                $response["gift_info"]=$all_content;
                return $response;
            });

            #RewardInfo
            if(\Auth::check()){

                $participate_info=\DB::table('participate_tbl')->where('participate_mobile','LIKE',\Auth::user()->user_mobile)->first();
                $data['data_Level']=$participate_info;

                $portal_gift_history = Cache::remember('portal_gift_history_'.\Auth::user()->user_mobile, 30, function () {

                    $gift_history =\DB::table('earn_paid_tbl')
                        ->where('earn_paid_tbl.earn_paid_user_type', 'participate')
                        ->where('earn_paid_tbl.earn_paid_participate_mobile', 'LIKE',\Auth::user()->user_mobile)
                        ->join('gift_tbl', 'gift_tbl.id', '=', 'earn_paid_tbl.request_gift_id')
                        ->select('earn_paid_tbl.id','earn_paid_tbl.earn_paid_user_type','earn_paid_tbl.earn_paid_participate_mobile','earn_paid_tbl.request_gift_id','earn_paid_tbl.participate_paid_points','earn_paid_tbl.earn_paid_payment_type','earn_paid_tbl.earn_paid_description','earn_paid_tbl.earn_paid_date','earn_paid_tbl.earn_paid_status','gift_tbl.gift_name','gift_tbl.gift_points','gift_tbl.gift_amount','gift_tbl.gift_image','gift_tbl.gift_get','gift_tbl.gift_campaign_id')
                        ->where('gift_campaign_id', NULL)
                        ->orderBy('earn_paid_tbl.id','DESC')
                        ->get();

                    return $gift_history;
                });
                $data['reward_history']=$portal_gift_history;

                $portal_participate_history = Cache::remember('portal_participate_history_'.\Auth::user()->user_mobile, 30, function () {

                    $participate_campaign_info= \DB::table('campaign_participate_tbl')
                        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                        ->where('campaign_participate_tbl.campaign_participate_mobile','LIKE',\Auth::user()->user_mobile)
                        ->select('campaign_tbl.*','campaign_participate_tbl.campaign_participate_mobile')
                        ->orderby('campaign_tbl.id', 'ASC')
                        ->get();

                    if(!empty($participate_campaign_info)  && (count($participate_campaign_info) > 0)){


                        foreach ($participate_campaign_info as $key => $campaign) {

                            $all_select_campaign[] = $campaign->id;

                        }

                        $total_campaign_question = \DB::table('question_tbl')
                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                            ->whereIn('question_tbl.question_campaign_id', $all_select_campaign)
                            ->select('question_tbl.*','campaign_tbl.campaign_name')
                            ->count();


                        $total_participate_question = \DB::table('question_tbl')
                            ->join('campaign_tbl', 'campaign_tbl.id', '=', 'question_tbl.question_campaign_id')
                            ->join('question_answer_tbl', 'question_answer_tbl.answer_question_id', '=', 'question_tbl.id')
                            ->where('question_answer_tbl.answer_participate_mobile','LIKE',\Auth::user()->user_mobile)
                            ->select(
                                'campaign_tbl.campaign_name',
                                'question_tbl.*',
                                'question_answer_tbl.answer_participate_mobile',
                                'question_answer_tbl.answer_participate_anonymous',
                                'question_answer_tbl.question_answer_option_1',
                                'question_answer_tbl.question_answer_option_2',
                                'question_answer_tbl.question_answer_option_3',
                                'question_answer_tbl.question_answer_option_4',
                                'question_answer_tbl.question_answer_option_5',
                                'question_answer_tbl.question_answer_option_6',
                                'question_answer_tbl.question_answer_option_7',
                                'question_answer_tbl.question_answer_option_8',
                                'question_answer_tbl.question_answer_option_9',
                                'question_answer_tbl.question_answer_option_10',
                                'question_answer_tbl.question_answer_option_11',
                                'question_answer_tbl.question_answer_text_value'
                            )
                            ->count();

                        $response["total_participate_campaign"]=isset($participate_campaign_info)? count($participate_campaign_info) : 0;

                        $response["total_campaign_question"]=$total_campaign_question;

                        $response["total_participate_question"]=$total_participate_question;

                        return $response;
                    }


                });

                $portal_participate_history["participate_info"]=$participate_info;
                $data['data_Level']=$portal_participate_history;
            }


            $data['rewardInfo'] = $portal_gift_info;
            $data['page_title'] = $this->page_title;

            /*echo '<pre>';
            print_r($data);
            exit;*/


            return view('frontend.pages.reward' , $data);
        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }
    /**
     * 404 Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index_404(Request $request)
    {

        $data['headerActive']='404';
        $data['page_title'] = $this->page_title;

        return view('frontend.pages.404', $data);
    }

    /**
     * News Details Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function newsDetailsPage($news_id)
    {
        try {

            $get_news_info = Cache::remember('portal_news_details_'. $news_id, 30, function () use($news_id) {
                $news_data = News::where('id',$news_id)->first();
                return $news_data;
            });

            $get_news_list = Cache::remember('home_news_details_list', 30, function () {

                $all_news_data = News::orderBy('updated_at', 'DESC')->paginate(12);
                $all_news_data->setPath(url('/news'));
                $pagination = $all_news_data->render();
                $response['perPage'] = $all_news_data->perPage();
                $response['pagination'] = $pagination;
                $response['news_info'] = $all_news_data;

                return $response;
            });

            $data['result_news'] = $get_news_list;

            $data['news_info'] = $get_news_info;
            $data['page_title'] = $this->page_title;


            return view('frontend.pages.survey-news-details', $data);


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }

    }

    /**
     * Survey Email Subscriber Add
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyEmailSubscriberAdd(Request $request)
    {

        try {

            $validator = \Validator::make($request->all(), [
                'subscriber_email' => 'required|email|unique:subscriber_mail_tbl',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $now = date('Y-m-d H:i:s');
            $update_data['subscriber_date']=date('Y-m-d');
            $update_data['subscriber_email']=$request->subscriber_email;
            $update_data['updated_at']=$now;

            $update_data['subscriber_status']='1';
            $update_data['created_at']=$now;
            $subscriber_insert= \DB::table('subscriber_mail_tbl')->insert($update_data);

            return redirect()->back()->with('success','Email Subscriber added successfully');

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect()->back()->with('error_message', $message);
        }
    }

    /**
     * Todo Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function todoPage(Request $request)
    {
        try {

            $data['page_title'] = $this->page_title;
            return view('frontend.pages.todo', $data);
        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }
}
