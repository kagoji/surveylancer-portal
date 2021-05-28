<?php

namespace App\Http\Controllers;

use App\CurlApiSystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{

  private $page_title = 'Page Tile';
    
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    private function getToken()
    {
       try{

            $curl = curl_init();

              curl_setopt_array($curl, array(
                CURLOPT_URL => "https://cms.surveylancer.com/api/v2/getAccessToken?user_app_key=43423234&imei_no=532334&",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
              ));

              $response = curl_exec($curl);
                if(curl_errno($curl)){
                  return view('frontend.pages.404');
                }
              curl_close($curl);
              $token_data = json_decode($response);

            Log::info('HomeTokenCheck: '.json_encode($token_data));

            $token_datas=isset($token_data->token)?$token_data->token:'';

            if(empty($token_datas))
              return "false";

            Session::put('token_datas',$token_datas);
            return $token_datas;

        }catch(Exception $e){

            return "false";
        }
    }

    public function __construct(Request $request)
    {
        $this->page_title = ucfirst($request->route()->getName());
        // \App\System::AccessLogWrite();
    }
    /**
     * Home
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function ParticipateAdd_Assign($id){

              $survey_id = $id;

                $data['headerActive']='surveyActive';
                $data['survey_id']=$survey_id;

        return view('frontend.pages.ParticipateAdd_Assign', $data);
      //return $survey_id;

    }

    public function ParticipateAddAndAssign(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        switch($request->submitbutton) {

            case 'with_participate':

              //dd('with');

              $data_with = json_encode(
                [

                  "userinfo"=>[
                    "surveyer_mobile"=>$request->surveyer_mobile
                  ],
                  "campaigninfo"=>[
                    "campaign_id"=>$request->campaign_id,
                    "participate_mobile"=>$request->participate_mobile
                  ],
                  "answerinfo"=>[
                    "disclose_name"=>0,
                    "participate_mobile"=>$request->participate_mobile,
                    "participate_name"=>$request->participate_name,
                    "participate_gender"=>$request->participate_gender,
                    "permission_for_analysis"=>1,


                    "participate_email"=>null,
                    "participate_age"=>null,
                    "participate_join_date"=>null,
                    "participate_district"=>null,
                    "participate_post_code"=>null,
                    "participate_address"=>null,
                    "participate_nid"=>null,
                    "participate_religion"=>null,
                    "participate_occupation"=>null,
                    "participate_zone"=>null,
                    // "campaign_participate_longitude"=>null,
                    // "campaign_participate_latitude"=>null
                  ]
                 ]
                );


          $response_addParticipate= CurlApiSystem::getRequestApi('surveyerParticipateAddAndAssign', $data_with, $token_datas);

          $data['participate_mbl']=$request->participate_mobile;

/////////////QUESTION PAGE SHOW//////////////////////

            $data_campaign_id = json_encode(array(
                  "campaigninfo"  =>  array(
                  "campaign_id" => $request->campaign_id,
               )));

          $data['participateQuestionInfo']= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

          $data['headerActive']='surveyActive';
          $data['participate_mbl']=$request->participate_mobile;
          $data['campaign_id']=$request->campaign_id;
          $data['is_disclose']=$request->is_disclose;

          $data['title_image']=isset($data['participateQuestionInfo']->select_campaign->campaign_image)? $data['participateQuestionInfo']->select_campaign->campaign_image : '';

          $numOfQuestion_all=isset($data['participateQuestionInfo']->all_question)? $data['participateQuestionInfo']->all_question : '';
          $data['numOfQuestion']=count($numOfQuestion_all);


          return view('frontend.pages.surveyquestion', $data);

          break;
          case 'without_participate':

          #dd('without');

            $data_campaign_id = json_encode(array(
                "campaigninfo"  =>  array(
                  "campaign_id" => $request->campaign_id,
            )));

            $data['participateQuestionInfo']= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

            $data['response_addParticipate']=123;
            $data['counter'] = 0;
            $data['participate_mbl']=121;

            $data['title_image']=isset($data['participateQuestionInfo']->select_campaign->campaign_image)? $data['participateQuestionInfo']->select_campaign->campaign_image : '';

            $numOfQuestion_all=isset($data['participateQuestionInfo']->all_question)? $data['participateQuestionInfo']->all_question : '';
          $data['numOfQuestion']=count($numOfQuestion_all);

          return view('frontend.pages.surveyquestion',$data);
        
        break;
        }

      }


    public function Visitor_question_show($id)
    {
        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        if (Session::get('user_mobile')) {
           
            return redirect()->away('/question/'.$id.'/0');

        }

        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');

        //For base decode section
        $camp_id=base64_decode($id);
        if(!strpos($camp_id, "_")){
          return redirect('/404');
        }else{
         $camp_id = explode("_",$camp_id)[1];
       }  

          $data_campaign_id = json_encode(array(
                "campaigninfo"  =>  array(
                "campaign_id" => $camp_id,
            )));

          $questionInfo= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);
          if(!isset($questionInfo->select_campaign->campaign_status) && ($questionInfo->select_campaign->campaign_status!=1)){
            return redirect('survey/Telecom#SurveyCategoryWrap')->with('errormessage', 'Sorry! No campaign found.');
          }
          $data['questionInfo']=$questionInfo;
          $data['counter'] = 0;

          $data['campaign_id']=$id;
          $data['headerActive']='surveyActive';
          $data['page_title'] = $this->page_title;
          $data['message']= "NotCompleted";
          $data['camp_id']=$camp_id;

          $data['title_image']=isset($questionInfo->select_campaign->campaign_image)? $questionInfo->select_campaign->campaign_image : '';

          $numOfQuestion_all=isset($questionInfo->all_question)? $questionInfo->all_question : '';
          $data['numOfQuestion']=count($numOfQuestion_all);
//dd($data);
        return view('frontend.pages.visitorSurvey',$data);
    }


    public function participate_question_show($camp_id,$is_disclose)
    {

        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');

        #Start: Token Section
          $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }
          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }
        #End: Token Section

        if (!Session::get('user_mobile')) {
            return redirect()->away('/Surveylancer_wants_to_know_your_opinion/'.$camp_id.'/');
        }


        if ($is_disclose!=1 && $is_disclose!=0) {
          $is_disclose=0;
        }

          //For base decode section
          $camp_id=base64_decode($camp_id);
          if(!strpos($camp_id, "_")){
            return redirect('/404');
          }else{
           $camp_id = explode("_",$camp_id)[1];
          }  


          $data_campaign_id = json_encode(array(
              "campaigninfo"  =>  array(
              "campaign_id" => $camp_id,
          )));

          $participateQuestionInfo_all= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);
          Log::info('ParticipanteCampaign: '.json_encode($participateQuestionInfo_all));
          
          if(!isset($participateQuestionInfo_all->select_campaign->campaign_status) && ($participateQuestionInfo_all->select_campaign->campaign_status!=1)) {
            return redirect('survey/Telecom#SurveyCategoryWrap')->with('errormessage', 'Sorry! No campaign found.');
          }

          $data['participateQuestionInfo']=$participateQuestionInfo_all;

          $data['counter'] = 0;
          $data['headerActive']='surveyActive';
          $data['participate_mbl']=$mobile;
          $data['campaign_id']=$camp_id;
          $data['is_disclose']=$is_disclose;

          $data['page_title'] = $this->page_title;

          $numOfQuestion_all=isset($participateQuestionInfo_all->all_question)? $participateQuestionInfo_all->all_question : '';
          $data['numOfQuestion']=count($numOfQuestion_all);

          $data['title_image']=isset($data['participateQuestionInfo']->select_campaign->campaign_image)? $data['participateQuestionInfo']->select_campaign->campaign_image : '';

        return view('frontend.pages.surveyquestion',$data);

      }


    public function resubmit_question_show($camp_id,$question_position,$mbl)
    {

         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

            $participate_mbl=$mbl;

            $data_campaign_id = json_encode(array(
                  "campaigninfo"  =>  array(
                  "campaign_id" => $camp_id,
               )));

            $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

            $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
            $data['questionData']=$questionData;
            
            $countArray = count($questionData);
            $data['countArray']=$countArray;

            $data['questionDataJson'] = json_encode($questionData);
            
            $data['counter'] = 0;
            $data['question_position']=$question_position;
            $data['participate_mbl']=$participate_mbl;


          $data['headerActive']='surveyActive';

        $data['page_title'] = $this->page_title;
        return view('frontend.pages.resubmit',$data);

      }

    public function anonymous_question_show($camp_id_ano,$is_disclose,$mobile)
    {

         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

            $data_campaign_id = json_encode(array(
                  "campaigninfo"  =>  array(
                  "campaign_id" => $camp_id_ano,
               )));

            $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

            $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
            $countArray = count($questionData);

            $questionDataJson = json_encode($questionData);
            $counter = 0;
            $participate_mbl=$mobile;

        $data['page_title'] = $this->page_title;

        $data['title_image']=isset($questionDatas->select_campaign->campaign_image)? $questionDatas->select_campaign->campaign_image : '';


        return view('frontend.pages.surveyquestion',compact('questionData','countArray','counter','questionDataJson','participate_mbl','data','is_disclose'));

      }


    public function profile(Request $request){


        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');


        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

         if (!$user_role || !$mobile) {
            $data['page_title'] = $this->page_title;
            return view('frontend.pages.surveyer_login' , $data);
         }

      if ($user_role=='surveyer') {

        #SURVEYER Profile Section
          $dataSurveyer = json_encode([
              "userinfo"=>[
              "surveyer_mobile"=>$mobile
              ]
            ]);
          $data['profile']= CurlApiSystem::getRequestApi('getSurveyerInfo', $dataSurveyer, $token_datas);

          if (!$data['profile']) {
            return view('frontend.pages.404');
          }

        #Surveyer Assigned Campain History
          $data['assign_history']= CurlApiSystem::getRequestApi('getSurveyerCampaignInfo', $dataSurveyer, $token_datas);

          if (!$data['assign_history']) {
              $data['assign_history']=null;
              //return view('frontend.pages.404');
          }
      }

      #START: Participate Profile Section
      if ($user_role=='participate' || $user_role=='requester') {

          $dataParticipate = json_encode([
              "userinfo"=>[
                "participate_mobile"=>$mobile
              ]
          ]);

          $data['profile']= CurlApiSystem::getRequestApi('getParticipateInfo', $dataParticipate, $token_datas);
          if (!$data['profile']) {
            return view('frontend.pages.404');
          }
      }
      #END: Participate Profile Section

      #START: Participate History
          $campain_history = json_encode([
              "userinfo"=>[
                "participate_mobile"=>$mobile
              ]
          ]);
          $data['History']= CurlApiSystem::getRequestApi('getCampaignParticipateInfo', $campain_history, $token_datas);
      #END: Participate History

      $data['headerActive']='profileActive';
      $data['all_district']=\App\Common::AllDistrict();
      return view('frontend.pages.profile', $data);

    }


    public function show_detailse(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }


      $user_mobile = $request->mobile;
      $category_id = $request->campain;
      $role = $request->role;


       if ($role=='12') {

            $data = json_encode([
                "accessinfo"=>[
                  "imei_no"=>"532334",
                  "token"=>$token_datas
                ],
                "userinfo"=>[
                "participate_mobile"=>$user_mobile
                ],
                "campaigninfo"=>[
                "campaign_id"=>$category_id
                ]
              ]);

            $LancerHistory_detail= CurlApiSystem::getRequestApi('getParticipateQuestionAnswerInfo', $data, $token_datas);

            $LancerHistory_details=isset($LancerHistory_detail->question_answer_info)? $LancerHistory_detail->question_answer_info : '';

            $LancerHistory_det=isset($LancerHistory_detail->campaign_info)? $LancerHistory_detail->campaign_info : '';

            $temp =  strval(  view( 'table_template', compact( 'LancerHistory_details','LancerHistory_det','role' ) ));

          return response()->json( $temp );
            # code...
        }

        /////HISTORY DRTAILS SURVEYER//

       if ($role=='11') {

            $data = json_encode([
                "accessinfo"=>[
                  "imei_no"=>"532334",
                  "token"=>$token_datas
                ],
                "userinfo"=>[
                "surveyer_mobile"=>$user_mobile
                ],
                "campaigninfo"=>[
                "campaign_id"=>$category_id
                ]
              ]);


              $LancerHistory_detail= CurlApiSystem::getRequestApi('getSurveyerAllContentCountdown', $data, $token_datas);

                $result_numberOfQuestions=isset($LancerHistory_detail->numberOfQuestions)? $LancerHistory_detail->numberOfQuestions : '';
                $result_all_content=isset($LancerHistory_detail->all_content)? $LancerHistory_detail->all_content : '';
                $role=11;

              $temps =  strval(  view( 'table_template', compact('result_numberOfQuestions','result_all_content','role' ) ));
               return response()->json( $temps );
            # code...
        }

    }



    public function home(Request $request)
    {

        $surveyer_mobile=Session::get('user_mobile');
        $token_datas=Session::get('token_datas');

         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

          $data['datas_getCategoryInfo'] = CurlApiSystem::getRequestApi('getCategoryInfo',null, $token_datas);

        #START SLIDER
       
          $data['top_slider']=CurlApiSystem::getRequestApi('getCampaignSliderInfo',null, $token_datas);
          $data['datas_slider'] = CurlApiSystem::getRequestApi('getCampaignDetails',null, $token_datas);
        #END SLIDER 

        #SATART: NEWS
          $data_news = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ]
          ]);
          $data['datas_news'] = CurlApiSystem::getRequestApi('getNewsInfo',$data_news, $token_datas);
        #END NEWS
         $is_visited=[];
        #START: Campain List
          if ($surveyer_mobile!='') {

              $data_getCamp = json_encode(array(
                  "userinfo"  =>  array(
                  "participate_mobile" => $surveyer_mobile,
              )));

              $participateInfos = CurlApiSystem::getRequestApi('getCampaignParticipateInfo',$data_getCamp, $token_datas);

             

              if (is_object($participateInfos)) {

                if (isset($participateInfos->campaign_participate_info) && is_array($participateInfos->campaign_participate_info)) {
                  
                      
                      if(count($participateInfos->campaign_participate_info)>0){

                          foreach ($participateInfos->campaign_participate_info as $key) {
                              array_push( $is_visited, $key->campaign_id);
                          }
                          
                      }
                  
                  }

              }
          }
          
          //////Campain List End
//dd($data);
          $data['is_visited'] = $is_visited;
          $data['headerActive']='homeActive';
          $data['page_title'] = $this->page_title;

          return view('home', $data);
        }

    /**
     * Survey Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function survey_index_login(Request $request)
    {

          $categoryName = $request->category_name;
          $data['categoryName'] = $categoryName;
          $surveyer_mobile=Session::get('user_mobile');
          $user_role=Session::get('user_role');


      #START: Token Collece
          $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }
      #END: Token Collece

      #START: Category Count
          $category_content= CurlApiSystem::getRequestApi('getCategoryInfo',null, $token_datas);
          
          if (isset($category_content->categoryinfo) && count($category_content->categoryinfo)>0) {
            $data['category_content']= $category_content;
            $categories = isset($category_content->categoryinfo)? $category_content->categoryinfo : '';
      #END: Category Count

      #START:  Campain Info Based On category ID
              if(!empty($categoryName)){

                $data_Telec = json_encode(array(
                  "categoryinfo"  =>  array(
                  "category_id" => $categories[0]->id,
                )));

              }else{
                  $data_Telec = json_encode(array(
                    "categoryinfo"  =>  array(
                    "category_id" => CurlApiSystem::findByNameFromArray($categories, $categoryName),
                  )));
              }

              $data['categoryContents']= CurlApiSystem::getRequestApi('getCategoryCampaignInfo', $data_Telec, $token_datas);
          }else{
            Log::info('SurveyPage: '.json_encode($category_content));
            return view('frontend.pages.404');
          }
      #END:  Campain Info Based On category ID

      #START: Surveyere Assign Campain--->TO-DO Category
            if ($user_role=='surveyer') {

              $data_toDo = json_encode(array(
                "userinfo"  =>  array(
                "surveyer_mobile" => $surveyer_mobile,
              )));

              $data['task_assign'] = CurlApiSystem::getRequestApi('getSurveyerCampaignInfo',$data_toDo, $token_datas);
            }
      #END: Surveyere Assign Campain--->TO-DO Category

      #START: Campain List
          if ($surveyer_mobile) {
          
            $data_getCampa = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $surveyer_mobile,
            )));

            $participateInformation = CurlApiSystem::getRequestApi('getCampaignParticipateInfo',$data_getCampa, $token_datas);

             //$participateInfos=gettype($participateInfors->campaign_participate_info);
              //$data['result_ParticipateInfo'] = $result_ParticipateInfo;

              if (is_object($participateInformation)) {

                if (isset($participateInformation->campaign_participate_info) && is_array($participateInformation->campaign_participate_info)) {
                
                    $is_visited=[];
                    if(count($participateInformation->campaign_participate_info)>0){

                        foreach ($participateInformation->campaign_participate_info as $key) {
                            array_push( $is_visited, $key->campaign_id);
                        }
                        $data['is_visited'] = $is_visited;
                    }else{ $data['is_visited'] = array("0"); }
                
                }else{
                    $data['is_visited'] = array("0");
                }
              }
          }
      #END: Campain List

        $data['headerActive']='surveyActive';
        $data['page_title'] = $this->page_title;
        $data['length']=count($data);

        return view('frontend.pages.survey', $data);

    }

    public function emailAdd_function(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        $email_data = json_encode([
              "userinfo"=>[
                "subscriber_email"=>$request->email
              ]
          ]);

        $questionDatas= CurlApiSystem::getRequestApi('subscribeEmail', $email_data, $token_datas);
        //#dd(property_exists($questionDatas,'success'));
        
        ////////Start: Success or failure message show

            if(property_exists($questionDatas,'success')){
                $successmessage = isset($questionDatas->success->successMessage)? $questionDatas->success->successMessage : '';
                return redirect('home')->with('success', $successmessage);

            }else{
                  Session::put('token_datas',null);
                  $errormessage = isset($questionDatas->errors->errorMessage)? $questionDatas->errors->errorMessage : '';
                return redirect('home')->with('errormessage', $errormessage);
            }

        ////////End: Success or failure message sho

    }


      #Start: To do page
        public function todo_index(Request $request)
    {

        $data['headerActive']='todoActive';
        $data['page_title'] = $this->page_title;
        
        return view('frontend.pages.todo', $data);
    }

        public function index_404(Request $request)
    {


        $data['headerActive']='todoActive';
        $data['page_title'] = $this->page_title;
        
        return view('frontend.pages.404', $data);
    }
    /**
     * News Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function news_index()
    {

         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

      try{
          $data_news = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ]
          ]);

          $datas_news= CurlApiSystem::getRequestApi('getNewsInfo', $data_news, $token_datas);
          $data['result_news']=isset($datas_news->news_info)?  $datas_news->news_info : '';

        $data['headerActive']='newsActive';
        $data['page_title'] = $this->page_title;

        return view('frontend.pages.news' , $data);
      
      }catch(Exception $e){

            return view('frontend.pages.404');
        }

    }
    /**
     * About Us Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function about_us_index()
    {

        $data['headerActive']='about_usActive';
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.about_us' , $data);
    }
    /**
     * Profile Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */


    // public function profile_index()
    // #Testing---function
    // {
    //     $data['page_title'] = $this->page_title;
    //     return view('frontend.pages.profile' , $data);
    // }

    public function reward_page(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');


        #START: Reward Information
        if(!is_null($mobile)){
          
          $data_reward = json_encode(array(
            "userinfo"  =>  array(
            "participate_mobile" => $mobile,
          )));

          #START: Reward History
            $data['reward_history'] = CurlApiSystem::getRequestApi('getParticipateGiftHistory', $data_reward, $token_datas);
            if (!$data['reward_history']) {
                $data['reward_history']=null;
            }
          #END: Reward History

          $data_Tele= CurlApiSystem::getRequestApi('getParticipateLevel', $data_reward, $token_datas);

          $data['data_Tele']=$data_Tele;
            if (!$data['data_Tele']) {
                $data['data_Tele']=null;
                $data['data_Level']=null;
            }else{
              $data['data_Level']=isset($data_Tele->participate_info)? $data_Tele->participate_info : '';
            }
        }else{
          $data['reward_history']=null;
          $data['data_Level']=null;
        }
        #END: Reward Information

        #START: Reward Ponits
          $data['rewardInfo']= CurlApiSystem::getRequestApi('getGiftInfo', NULL, $token_datas);
        #END: Reward Ponits


        $data['headerActive']='rewardActive';
        return view('frontend.pages.reward' , $data);
    }


    public function surveydetails_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveydetails' , $data);
    }



    public function surveynewsdetails_index($id)
    {
        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

      try{
          
          $data_news = json_encode([
            "accessinfo"=>[
              "imei_no"=>"532334",
              "token"=>$token_datas
            ]
          ]);

          $datas_news= CurlApiSystem::getRequestApi('getNewsInfo', $data_news, $token_datas);
          $result_news=isset($datas_news->news_info)? $datas_news->news_info :'';
          $data['result_news']=$result_news;
          $data['headerActive']='newsActive';
          $data['id']=$id;

        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveynewsdetails' , $data);

      }catch(Exception $e){

            return view('frontend.pages.404');
        }
    }


    public function surveyer_login_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveyer_login' , $data);
    }
    /**
     * surveyer_signUp_index Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyer_signUp_index($mobile=null)
    {

        $data['mobile'] = $mobile;
        $data['page_title'] = $this->page_title;

        // $data['districts'] = DB::table('tbl_districts')->select('id', 'name')->get();


        $data['all_district']=\App\Common::AllDistrict();


        // return view('frontend.pages.surveyer_signUp' , $data);
        return view('frontend.pages.surveyer_signUp', $data);
    }
    /**
     * surveyer_login Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function forgotpassword($mobile=null)
    {
        $data['page_title'] = $this->page_title;
        // return view('frontend.pages.forgotpassword' , $data);
        return view('frontend.pages.forgotpassword' , compact('mobile','data'));
    }


    public function giftClaim($mbl,$gift_id,$typ)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

      try{
         $mbl=$mbl;
         $gift_id=$gift_id;

              $data_q = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $mbl,
              "request_gift_id" => $gift_id,
              "earn_paid_description" => 'hello'
           )));


          $result_giftClaim= CurlApiSystem::getRequestApi('getParticipateGiftClaim', $data_q, $token_datas);

          if(property_exists($result_giftClaim,'success')){
            $successmessage = isset($result_giftClaim->success->successMessage)? $result_giftClaim->success->successMessage : '';
            return redirect('reward')->with('success', $successmessage);
          }elseif(property_exists($result_giftClaim,'errors')){
              Session::put('token_datas',null);
              $errormessage = isset($result_giftClaim->errors->errorMessage)? $result_giftClaim->errors->errorMessage : '';
              return redirect('reward')->with('errormessage', $errormessage);
          }

      }catch(Exception $e){

            return view('frontend.pages.404');
        }

    }


    public function survey_category()
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        # Category START
          $data_var = json_encode(array(
                "userinfo"  =>  array(
                "category" => 'all',
             )));

            $data_category= CurlApiSystem::getRequestApi('getCategoryInfo', $data_var, $token_datas);

            $data_category=isset($data_category->categoryinfo)? $data_category->categoryinfo : '';

            #Category End


            if(isset($_GET['id']) && !empty($_GET['id'])){
              $id = $_GET['id'];
            }else{
              $id = '';
              if(!empty($data_category)){
                foreach($data_category as $key => $value){

                  $id = isset($value->id)? $value->id : '';
                  break;

                }
              }
            }

          # Campaign Category START

            $camp_data = json_encode(array(
              "categoryinfo"  =>  array(
              "category_id" => $id,
            )));

            $data_campaign= CurlApiSystem::getRequestApi('getCategoryCampaignInfo', $camp_data, $token_datas);

            $data_campaign=isset($data_campaign->campaign_info)? $data_campaign->campaign_info : '';

           # Campaign Category END


        $data['data_category'] = $data_category;
        $data['data_campaign'] = $data_campaign;
        $data['id'] = $id;
        $data['page_title'] = $this->page_title;

        return view('frontend.pages.survey-category' , $data);
    }


    public function otp(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        $data['page_title'] = $this->page_title;
          $data['user_mobile'] =null;

        return view('frontend.pages.otp' , $data);
    }


    public function otp_send(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }


        $number_length=substr($request->user_mobile, -11);


          //Check Users
            $check_info = json_encode(array(
              "userinfo"  =>  array(
              "user_mobile" => $number_length,
            )));

            $user_infos= CurlApiSystem::getRequestApi('userIndentify', $check_info, $token_datas);
            if($user_infos){
                return redirect('surveyer_login')->with('errormessage', "You already have an account. Please login.");
            }

        $prefix=substr($number_length, 0, -9);
        
        if ($prefix!=01) {
            $data['user_mobile']=null;
            $data['errormessage']='Invalid number. Please provide 11 digit mobile number.';
            return view('frontend.pages.otp',$data);
        }

          $otp_data = json_encode(array(
              "accessinfo"  =>  array(
              "token" => $token_datas,
            ),
              "userinfo"  =>  array(
              "user_mobile" => $number_length,
            )));
          
            $result_otp= CurlApiSystem::getRequestApi_with_false('otpSend', $otp_data, $token_datas);

            if(isset($result_otp->errors)){

              $errormessage = isset($result_otp->errors->errorMessage)? $result_otp->errors->errorMessage : '';

              $data['user_mobile']=$number_length;
              $data['errormessage']=$errormessage;
              return view('frontend.pages.otp' , $data);

            }
          

          Session::put('otp_send_mobile',$request->user_mobile);

         //$data['page_title'] = $this->page_title;

        // return view('frontend.pages.otp' , $data);
        return redirect()->route('otp_send_view');
    }

    

    public function otp_send_view(Request $request)
    {

      $otp_send_mobile=Session::get('otp_send_mobile');
      
      $data['user_mobile'] = $otp_send_mobile;
    
    return view('frontend.pages.otp' , $data);
    }
    

    public function otp_verefy(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

      try{

          $verefy_data = json_encode(array(
              "accessinfo"  =>  array(
              "token" => $token_datas,
            ),
              "userinfo"  =>  array(
              "user_mobile" => $request->user_mobile,
              "otp"=>$request->otp
            )));

          $verefy_otp= CurlApiSystem::getRequestApi('otpVerify', $verefy_data, $token_datas);
          if(!$verefy_otp){

            $data['user_mobile'] = $request->user_mobile;
            $data['page_title'] = $this->page_title;
            $data['errormessage']='wrong otp';
           
            return view('frontend.pages.otp' , $data);

          }
         
          if(property_exists($verefy_otp,'success')){

            // START: Auto signUp
                $data_p_registration = json_encode(array(
                  "userinfo"  =>  array(   
                  "participate_name" => null, 
                  "participate_mobile" => $request->user_mobile, 
                  "participate_email" => null, 
                  "participate_age" => null, 
                  "participate_join_date" => null, 
                  "participate_district" =>null, 
                  "participate_post_code" =>null, 
                  "participate_address" =>null, 
                  "participate_nid" =>null, 
                  "participate_gender" =>null, 
                  "participate_religion" =>null, 
                  "participate_occupation" =>null, 
                  "participate_zone" =>null, 
                  "password" => null,
                  "publisher_id" =>Session::get('publisher_id'),
                )));

                $signup= CurlApiSystem::getRequestApi('participateRegistration', $data_p_registration, $token_datas);
                
                if(property_exists($signup,'participateinfo')){

                  $data['mobile']=base64_encode($request->user_mobile);
                  $data['page_title'] = $this->page_title;

                  //return view('frontend.pages.surveyer_signUp' , $data);

                  $mobile=base64_encode($request->user_mobile);

                  return redirect()->away('/surveyer_signUp/'.$mobile);

                }else{
                  return redirect('surveyer_login')->with('errormessage', "You already have an account. Please login.");
                }

            // END:Auto signUp

              return view('frontend.pages.todo' , $data);
          }else{

                $data['user_mobile'] = $request->user_mobile;
                $data['page_title'] = $this->page_title;

                return view('frontend.pages.otp' , $data);
          }

      }catch(Exception $e){

            return view('frontend.pages.404');
        }
          
    }


    public function test01(Request $request)
    {

      $data['headerActive']='surveyActive';
      $data['page_title'] = $this->page_title;
      return view('frontend.pages.test' , $data);
    }


}
