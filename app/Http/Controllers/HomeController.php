<?php

namespace App\Http\Controllers;

use App\CurlApiSystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    private function getToken(){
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
        curl_close($curl);

            $token_data = json_decode($response);
            $token_datas=$token_data->token;

            Session::put('token_datas',$token_datas);

      return $response;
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

        $token_datas=Session::get('token_datas');

         if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;

         }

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

          $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

          $data['questionData']=isset($questionDatas->all_question)? $questionDatas->all_question : '';

          $data['campaign_detail']=isset($questionDatas->select_campaign)? $questionDatas->select_campaign : '';




          $data['headerActive']='surveyActive';
          $data['participate_mbl']=$request->participate_mobile;
          $data['campaign_id']=$request->campaign_id;
          $data['is_disclose']=$request->is_disclose;

          return view('frontend.pages.surveyquestion', $data);

          break;




          case 'without_participate':

          #dd('without');

                $data_campaign_id = json_encode(array(
                      "campaigninfo"  =>  array(
                      "campaign_id" => $request->campaign_id,
                   )));

                  $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

                $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';

                $countArray = count($questionData);

                $questionDataJson = json_encode($questionData);
                $response_addParticipate=123;
                $counter = 0;
                $participate_mbl=121;
                return view('frontend.pages.surveyquestion',compact('response_addParticipate','questionData','countArray','counter','questionDataJson','participate_mbl'));


              break;
          }




////QUESTION PAGE SHOW////


      }


    public function Visitor_question_show($id)
    {

        $camp_id=base64_decode($id);
        $camp_id= (explode("_",$camp_id)[1]);

        $token_datas=Session::get('token_datas');

         if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }


          $data_campaign_id = json_encode(array(
                "campaigninfo"  =>  array(
                "campaign_id" => $camp_id,
            )));


          $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);
//dd($questionDatas);
          $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
          $data['questionData']=isset($questionDatas->all_question)? $questionDatas->all_question : '';
          $data['campaign_detail']=isset($questionDatas->select_campaign)? $questionDatas->select_campaign : '';



            // $data['countArray'] = count($questionData);

            // $data['questionDataJson'] = json_encode($questionData);
            $data['counter'] = 0;

          $data['headerActive']='surveyActive';

          $data['campaign_id']=$id;

        $data['page_title'] = $this->page_title;

          $message = "NotCompleted";

          $data['message']=$message;
          $data['camp_id']=$camp_id;

        //dd($data);

        return view('frontend.pages.visitorSurvey',$data);

      }



    public function resubmit_question_show($camp_id,$question_position,$mbl)
    {

         $token_datas=Session::get('token_datas');

         if (!$token_datas) {
             
             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;

         }

                $participate_mbl=$mbl;

                $data_campaign_id = json_encode(array(
                      "campaigninfo"  =>  array(
                      "campaign_id" => $camp_id,
                   )));

                $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

                $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
                $data['questionData']=$questionData;
                //dd($questionData);
                $countArray = count($questionData);
                $data['countArray']=$countArray;

                $data['questionDataJson'] = json_encode($questionData);
                // $response_addParticipate=123;
                $data['counter'] = 0;
                $data['question_position']=$question_position;
                $data['participate_mbl']=$participate_mbl;

                // $participate_mbl=121;
//dd($questionDataJson);

          $data['headerActive']='surveyActive';

        $data['page_title'] = $this->page_title;
                return view('frontend.pages.resubmit',$data);

      }


    public function participate_question_show($camp_id,$is_disclose){

        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');

        if ($is_disclose!=1 && $is_disclose!=0) {
          $is_disclose=0;
        }

        $camp_id=base64_decode($camp_id);
        $camp_id= (explode("_",$camp_id)[1]);

        // $camp_id= isset( (explode("_",$camp_id)[1]) );

        // if(!$camp_id){
        // //dd(12);
        // return redirect()->route('home');
        // }

        //dd($camp_id);

         $token_datas=Session::get('token_datas');

         if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;

         }


          $data_campaign_id = json_encode(array(
                "campaigninfo"  =>  array(
                "campaign_id" => $camp_id,
             )));

          $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);
          $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
          $data['questionData']=isset($questionDatas->all_question)? $questionDatas->all_question : '';



            $data['countArray'] = count($questionData);

            $data['questionDataJson'] = json_encode($questionData);
            $data['counter'] = 0;

          $data['headerActive']='surveyActive';

          $data['participate_mbl']=$mobile;
          $data['campaign_id']=$camp_id;
          $data['is_disclose']=$is_disclose;

        $data['page_title'] = $this->page_title;
          $data['campaign_detail']=isset($questionDatas->select_campaign)? $questionDatas->select_campaign : '';

        //dd($data);

        return view('frontend.pages.surveyquestion',$data);

        //return view('frontend.pages.surveyquestion',compact('questionData','countArray','counter','questionDataJson','participate_mbl','data'));

      }



    public function anonymous_question_show($camp_id_ano,$is_disclose,$mobile)
    {

         $token_datas=Session::get('token_datas');

         if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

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
        return view('frontend.pages.surveyquestion',compact('questionData','countArray','counter','questionDataJson','participate_mbl','data','is_disclose'));

      }


    public function surveyquestion_form($id){

      $survey_id = $id;
      // dd($survey_id);

        $data = json_encode([
            "accessinfo"=>[
              "imei_no"=>"532334",
              "token"=>$token_datas
            ],
            "campaigninfo"=>[
            "campaign_id"=>$survey_id
            ]
          ]);

          $curl = curl_init();

          curl_setopt_array($curl, array(
          CURLOPT_URL => "https://cms.surveylancer.com/api/v2/getCampaignQuestionInfo",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS =>$data,
          CURLOPT_HTTPHEADER => array(
            "Content-Type: application/json",
            "Authorization: Bearer ".$token_datas
            ),
          ));

        $response = curl_exec($curl);

        curl_close($curl);
        $questionDatas = json_decode($response);

        $questionData=isset($questionDatas->all_question)?  $questionDatas->all_question : '';
        // dd($questionData->all_question);
        return view('frontend.pages.surveyquestion',compact('questionData'));

    }



    public function profile(Request $request){

// $category_id=$campaign_id;
// dd($campaign_id);

        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');


        $token_datas=Session::get('token_datas');

         if (!$token_datas) {
            
             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

         if (!$user_role || !$mobile) {
            $data['page_title'] = $this->page_title;
            return view('frontend.pages.surveyer_login' , $data);
         }

      if ($user_role=='surveyer') {

        #SURVEYER Profile Section

          $dataSurveyer = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ],
              "userinfo"=>[
              "surveyer_mobile"=>$mobile
              ]
            ]);

          $questionDatas= CurlApiSystem::getRequestApi('getSurveyerInfo', $dataSurveyer, $token_datas);
          $data['profileData']=isset($questionDatas->surveyerinfo)? $questionDatas->surveyerinfo : '';
          $data['profile_complete_percent']=isset($questionDatas->profile_complete_percent)? $questionDatas->profile_complete_percent : '';


        #TO DO(nije participate add kore)---History

          $data_toDoHistory = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ],
              "userinfo"=>[
              "surveyer_mobile"=>$mobile
              ]
            ]);

          $toDoHistory= CurlApiSystem::getRequestApi('getSurveyerCampaignInfo', $data_toDoHistory, $token_datas);
          $data['toDoHistory_all_content']=isset($toDoHistory->all_content)? $toDoHistory->all_content :'';

      }


        #Participate Profile Section

      if ($user_role=='participate' || $user_role=='requester') {

            $dataParticipate = json_encode([
                "accessinfo"=>[
                  "imei_no"=>"532334",
                  "token"=>$token_datas
                ],
                "userinfo"=>[
                "participate_mobile"=>$mobile
                ]
            ]);

          $profile_participate_Datas= CurlApiSystem::getRequestApi('getParticipateInfo', $dataParticipate, $token_datas);
          $data['profileData']=isset($profile_participate_Datas->participateinfo)? $profile_participate_Datas->participateinfo : '';
          $data['profile_complete_percent']=isset($profile_participate_Datas->profile_complete_percent)? $profile_participate_Datas->profile_complete_percent : '';

      }


        #TO Lancer(Participate)----History


            $data_participateLancerHistory = json_encode([
                "accessinfo"=>[
                  "imei_no"=>"532334",
                  "token"=>$token_datas
                ],
                "userinfo"=>[
                "participate_mobile"=>$mobile
                ]
            ]);


            $LancerHistory= CurlApiSystem::getRequestApi('getCampaignParticipateInfo', $data_participateLancerHistory, $token_datas);
            $data['LancerHistory_all_content']=isset($LancerHistory->campaign_participate_info)? $LancerHistory->campaign_participate_info : '';


        #TO Lancer(Participate)-----History

            $data_push = json_encode([
                "accessinfo"=>[
                  "imei_no"=>"532334",
                  "token"=>$token_datas
                ]
              ]);

            $PushHistory= CurlApiSystem::getRequestApi('getPushHistory', $data_participateLancerHistory, $token_datas);
            $data['PushHistory_all_content']=isset($PushHistory->push_history_info->data)? $PushHistory->push_history_info->data :'';


        $data['headerActive']='profileActive';

        $data['all_district']=\App\Common::AllDistrict();
        return view('frontend.pages.profile', $data);

    }


    public function show_detailse(Request $request)
    {

        $token_datas=Session::get('token_datas');

         if (!$token_datas) {
            
             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }


      $user_mobile = $request->mobile;
      $category_id = $request->campain;
      $role = $request->role;

      // $profileData = json_decode($request->profileDataJson);
      // $toDoHistory_all_content = json_decode($request->toDoHistory_all_contentJson);
      // $LancerHistory_all_content = json_decode($request->LancerHistory_all_contentJson);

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

         if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

          $data_var = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $request->participate_mobile,
          )));

            $datas_getCategoryInfo = CurlApiSystem::getRequestApi('getCategoryInfo',null, $token_datas);

            $data['datas2']=isset($datas_getCategoryInfo->categoryinfo)? $datas_getCategoryInfo->categoryinfo : '';


        #START SLIDER 

        $data_slider = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $request->participate_mobile,
        )));


          $datas_slider = CurlApiSystem::getRequestApi('getCampaignDetails',null, $token_datas);

          $data['result_slider']=isset($datas_slider->campaign_info)? $datas_slider->campaign_info : '';

        #END SLIDER 


        #SATART: NEWS

          $data_news = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ]
          ]);

          $datas_news = CurlApiSystem::getRequestApi('getNewsInfo',$data_news, $token_datas);

            $data['result_news']=isset($datas_news->news_info)? $datas_news->news_info : '';

        #END NEWS

        /////Campain List Start
          if ($surveyer_mobile!='') {

              $data_getCamp = json_encode(array(
                  "userinfo"  =>  array(
                  "participate_mobile" => $surveyer_mobile,
              )));

              $data_getCamp_ = CurlApiSystem::getRequestApi('getCampaignParticipateInfo',$data_getCamp, $token_datas);

              $result_ParticipateInfo=isset($data_getCamp_->campaign_participate_info)? $data_getCamp_->campaign_participate_info :'';

              $data['result_ParticipateInfo'] = $result_ParticipateInfo;


                if ($result_ParticipateInfo!="There are no participate campaign info") {
                  $is_visited=[];
                    foreach ($result_ParticipateInfo as $key) {
                        array_push( $is_visited, $key->campaign_id);
                      }

                      $data['is_visited'] = $is_visited;
                }else{
                  $data['is_visited'] = array("0");
                }
          }
          
          //////Campain List End

          $data['headerActive']='homeActive';
          $data['page_title'] = $this->page_title;

          return view('home', $data);
    }
    /**
     * Survey Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */



    public function emailAdd_function(Request $request)
    {

        $token_datas=Session::get('token_datas');

         if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

        $email_data = json_encode([
              "userinfo"=>[
                "subscriber_email"=>$request->email
              ]
          ]);

        $questionDatas= CurlApiSystem::getRequestApi('subscribeEmail', $email_data, $token_datas);

        ////////Start: Success or failure message show

            if(property_exists($questionDatas,'success')){
                $successmessage = isset($questionDatas->success->successMessage)? $questionDatas->success->successMessage : '';
                return redirect('home')->with('success', $successmessage);

            }elseif(property_exists($questionDatas,'errors')){
                  $errormessage = isset($questionDatas->errors->errorMessage)? $questionDatas->errors->errorMessage : '';
                return redirect('home')->with('errormessage', $errormessage);
            }

        ////////End: Success or failure message show




    }


        public function survey_index_login(Request $request)
    {

           $token_datas=Session::get('token_datas');

           //if (!$token_datas) {
               $tokenValues = $this->getToken();

             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
           //}


            $categoryName = $request->category_name;
            $data['categoryName'] = $categoryName;

         #START: Category Count

           $datas = CurlApiSystem::getRequestApi('getCategoryInfo',null, $token_datas);
           $catrgories = isset($datas->categoryinfo)? $datas->categoryinfo : '';
           $data['categories']= $catrgories;

         #END: Category Count


        #START:  Campain Info Based On category ID

          if(!$categoryName){

            $data_Telec = json_encode(array(
              "categoryinfo"  =>  array(
              "category_id" => $catrgories[0]->id,
            )));

            $data_Telecom_= CurlApiSystem::getRequestApi('getCategoryCampaignInfo', $data_Telec, $token_datas);
            $data['categoryContents']=isset($data_Telecom_->campaign_info)? $data_Telecom_->campaign_info : '';

          }else{
              $data_Telec = json_encode(array(
                "categoryinfo"  =>  array(
                "category_id" => CurlApiSystem::findByNameFromArray($catrgories, $categoryName),
              )));

              $data_Telecom_= CurlApiSystem::getRequestApi('getCategoryCampaignInfo', $data_Telec, $token_datas);
              $data['categoryContents']=isset($data_Telecom_->campaign_info)? $data_Telecom_->campaign_info : '';
          }

        #END:  Campain Info Based On category ID



        #START: TO-DO Category
            $surveyer_mobile=Session::get('user_mobile');
            $user_role=Session::get('user_role');

          if ($user_role=='surveyer') {

            $data_toDo = json_encode(array(
              "userinfo"  =>  array(
              "surveyer_mobile" => $surveyer_mobile,
            )));

            $data_toDo_ = CurlApiSystem::getRequestApi('getSurveyerCampaignInfo',$data_toDo, $token_datas);
            // $result_toDo=$data_toDo_->all_content;
            $result_toDo=isset($data_toDo_->all_content)? $data_toDo_->all_content : '';
            $data['result_toDo']=$result_toDo;
            // $data['result_campaign_participate']=$data_toDo_->campaign_participate;
            $data['result_campaign_participate']=isset($data_toDo_->campaign_participate)? $data_toDo_->campaign_participate : '';
          }

        #END: TO-DO Category


        #START: Campain List

            $data_getCamp = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $surveyer_mobile,
            )));

            $data_getCamp_ = CurlApiSystem::getRequestApi('getCampaignParticipateInfo',$data_getCamp, $token_datas);
            $result_ParticipateInfo=isset($data_getCamp_->campaign_participate_info)? $data_getCamp_->campaign_participate_info :'';
            $data['result_ParticipateInfo'] = $result_ParticipateInfo;


          if ($result_ParticipateInfo!="There are no participate campaign info") {
            $is_visited=[];
              foreach ($result_ParticipateInfo as $key) {
                  array_push( $is_visited, $key->campaign_id);
                }

                $data['is_visited'] = $is_visited;
          }else{
            $data['is_visited'] = array("0");
          }

      #END: Campain List


      #START: SLIDER
/*
        $data_slider = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $request->participate_mobile,
           )));

        $datas_slider= CurlApiSystem::getRequestApi('getCampaignDetails', $data_slider, $token_datas);
        $data['result_slider']=isset($datas_slider->campaign_info)? $datas_slider->campaign_info : '';
*/
      #END:SLIDER


        $data['headerActive']='surveyActive';
        $data['page_title'] = $this->page_title;
        $data['length']=count($data);


        return view('frontend.pages.survey', $data);
    }


        public function todo_index(Request $request)
    {


        $data['headerActive']='todoActive';
        $data['page_title'] = $this->page_title;
        //  dd($data);
        return view('frontend.pages.todo', $data);
    }

        public function index_404(Request $request)
    {


        $data['headerActive']='todoActive';
        $data['page_title'] = $this->page_title;
        //  dd($data);
        return view('frontend.pages.404', $data);
    }
    /**
     * News Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function news_index()
    {

         $token_datas=Session::get('token_datas');

         if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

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


    public function profile_index()
    #Testing---function
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.profile' , $data);
    }

    /**
     * Reward Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function reward_index()
    {

        $token_datas=Session::get('token_datas');

          if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

            $data = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ]
            ]);


          $data_res= CurlApiSystem::getRequestApi('getGiftInfo', $data_news, $token_datas);

          $data['data_result_gift']=$data_res->gift_info;

        return view('frontend.pages.rewardPage' ,$data);

    }

    public function reward_page(Request $request)
    {

        $token_datas=Session::get('token_datas');

          if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');

            $data_Telec = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $mobile,
            )));


        $data_Tele= CurlApiSystem::getRequestApi('getParticipateLevel', $data_Telec, $token_datas);

          $data['data_Tele']=$data_Tele;

            if(property_exists($data_Tele,'errors')){
              //$data_Level=null;
              $data['data_Level']=null;
            }else{

              $data['data_Level']=isset($data_Tele->participate_info)? $data_Tele->participate_info : '';

            }


    /////////////////////////////////

            $data_getGiftInfo = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ]
            ]);

          $data_res= CurlApiSystem::getRequestApi('getGiftInfo', $data_getGiftInfo, $token_datas);
          $data['data_result_gift']=isset($data_res->gift_info)? $data_res->gift_info : '';


        #Gift History

            $data_gift_histry = json_encode([
              "userinfo"=>[
                "participate_mobile"=>$mobile,
              ]
            ]);

          $data_response_gift_histry= CurlApiSystem::getRequestApi('getParticipateGiftHistory', $data_gift_histry, $token_datas);



            if(property_exists($data_response_gift_histry,'errors')){
              $data_gift_history=null;
              $data['data_gift_history']=null;
            }else{
              $data['data_gift_history']=isset($data_response_gift_histry->gift_history_info->data)? $data_response_gift_histry->gift_history_info->data : '';

            }

        $data['headerActive']='rewardActive';

        return view('frontend.pages.reward' , $data);

    }


    public function surveydetails_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveydetails' , $data);
    }


    public function surveyquestion_index()
    {
/*
         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;
                  //dd($request);
          $data_q = json_encode(array(
              "campaigninfo"  =>  array(
              "campaign_id" => 2,
           )));

            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCampaignQuestionInfo",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_q,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                  "Authorization: Bearer ".$token_datas
                  ),
                ));

            $response = curl_exec($curl);

            curl_close($curl);

            //dd($response);
            $data_q = json_decode($response);

            $data_ques=isset($data_q->all_question)? $data_q->all_question : '';


        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveyquestion' , compact('data_ques','data'));
*/
    }


    public function surveynewsdetails_index($id)
    {
        $token_datas=Session::get('token_datas');

          if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }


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

        $token_datas=Session::get('token_datas');

          if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

         $mbl=$mbl;
         $gift_id=$gift_id;

          //dd($user_role,$mobile);
              $data_q = json_encode(array(
              "userinfo"  =>  array(
              "participate_mobile" => $mbl,
              "request_gift_id" => $gift_id,
              "earn_paid_description" => 'hello'
           )));


          $result_giftClaim= CurlApiSystem::getRequestApi('getParticipateGiftClaim', $data_q, $token_datas);
          //$data['toDoHistory_all_content']=isset($toDoHistory->all_content)? $toDoHistory->all_content :'';

          if(property_exists($result_giftClaim,'success')){
            $successmessage = isset($result_giftClaim->success->successMessage)? $result_giftClaim->success->successMessage : '';
            return redirect('reward')->with('success', $successmessage);
          }elseif(property_exists($result_giftClaim,'errors')){
              $errormessage = isset($result_giftClaim->errors->errorMessage)? $result_giftClaim->errors->errorMessage : '';
              return redirect('reward')->with('errormessage', $errormessage);
          }

      }



    public function survey_category()
    {

        $token_datas=Session::get('token_datas');

          if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
         }

        # Category START
          $data_var = json_encode(array(
                "userinfo"  =>  array(
                "category" => 'all',
             )));

            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => "https://cms.surveylancer.com/api/v2/getCategoryInfo",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS =>$data_var,
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                ),
              ));

            $response = curl_exec($curl);

            curl_close($curl);

            $data_category = json_decode($response);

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

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "https://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$camp_data,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);

            $data_campaign = json_decode($response);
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

        $token_datas=Session::get('token_datas');

          if (!$token_datas) {

             $tokenValues = $this->getToken();
             $token_data = json_decode($tokenValues);
             $token_datas=$token_data->token;
          }


        $data['page_title'] = $this->page_title;
          $data['user_mobile'] =null;

        return view('frontend.pages.otp' , $data);
    }


    public function otp_send(Request $request)
    {

       // $token_datas=Session::get('token_datas');
//dd($token_datas);

             $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


          $otp_data = json_encode(array(
              "accessinfo"  =>  array(
              "token" => $token_datas,
            ),
              "userinfo"  =>  array(
              "user_mobile" => $request->user_mobile,
            )));

            
          $result_otp= CurlApiSystem::getRequestApi('otpSend', $otp_data, $token_datas);


          $data['user_mobile'] = $request->user_mobile;
          

        $data['page_title'] = $this->page_title;

        return view('frontend.pages.otp' , $data);
    }

    public function otp_verefy(Request $request)
    {

       // $token_datas=Session::get('token_datas');
//dd($token_datas);

             $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


          $verefy_data = json_encode(array(
              "accessinfo"  =>  array(
              "token" => $token_datas,
            ),
              "userinfo"  =>  array(
              "user_mobile" => $request->user_mobile,
              "otp"=>$request->otp
            )));

            
          $verefy_otp= CurlApiSystem::getRequestApi('otpVerify', $verefy_data, $token_datas);


        $data['mobile']=base64_encode($request->user_mobile);

        $data['page_title'] = $this->page_title;

        return view('frontend.pages.surveyer_signUp' , $data);
    }


    public function test01(Request $request)
    {

      $data['headerActive']='surveyActive';
      $data['page_title'] = $this->page_title;
      return view('frontend.pages.test' , $data);
    }


}
