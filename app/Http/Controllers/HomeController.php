<?php

namespace App\Http\Controllers;

use App\CurlApiSystem;
use Illuminate\Http\Request;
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
          CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getAccessToken?user_app_key=43423234&imei_no=532334&",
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

    public function ParticipateAddAndAssign(Request $request){
      

           $tokenValues = $this->getToken();
           $token_data = json_decode($tokenValues);
           $token_datas=$token_data->token;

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
                  CURLOPT_POSTFIELDS =>$data_campaign_id,
                  CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                    "Authorization: Bearer ".$token_datas
                    ),
                  ));

                $response_ques = curl_exec($curl);

                curl_close($curl);
                $questionDatas = json_decode($response_ques);

                $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
                //dd($questionData);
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


    public function Visitor_question_show($id){

        //dd($camp_id,$is_disclose);

        $camp_id=base64_decode($id);
        $camp_id= (explode("_",$camp_id)[1]);
        //dd($camp_id);

         $tokenValues = $this->getToken();
         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


          $data_campaign_id = json_encode(array(
                "campaigninfo"  =>  array(   
                "campaign_id" => $camp_id,
            )));


          $questionDatas= CurlApiSystem::getRequestApi('getCampaignQuestionInfo', $data_campaign_id, $token_datas);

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
        
        //dd($data);

        return view('frontend.pages.visitorSurvey',$data);

      }



    public function resubmit_question_show($camp_id,$question_position,$mbl){
      

         $tokenValues = $this->getToken();
         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

$participate_mbl=$mbl;

                $data_campaign_id = json_encode(array(
                      "campaigninfo"  =>  array(   
                      "campaign_id" => $camp_id,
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
                  CURLOPT_POSTFIELDS =>$data_campaign_id,
                  CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                    "Authorization: Bearer ".$token_datas
                    ),
                  ));

                $response_ques = curl_exec($curl);

                curl_close($curl);
                $questionDatas = json_decode($response_ques);

                $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
                //dd($questionData);
                $countArray = count($questionData);
                
                $questionDataJson = json_encode($questionData);
                // $response_addParticipate=123;
                $counter = 0;
                // $participate_mbl=121;
//dd($questionDataJson);
        $data['page_title'] = $this->page_title;
                return view('frontend.pages.resubmit',compact('questionData','countArray','counter','questionDataJson','participate_mbl','data','question_position'));

      }


    public function participate_question_show($camp_id,$is_disclose){
        
        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');


        //dd($camp_id,$is_disclose);

        $camp_id=base64_decode($camp_id);
        $camp_id= (explode("_",$camp_id)[1]);
        //dd($camp_id);

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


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



    public function anonymous_question_show($camp_id_ano,$is_disclose,$mobile){
      
        //dd($camp_id_ano,$is_disclose);
         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


                $data_campaign_id = json_encode(array(
                      "campaigninfo"  =>  array(   
                      "campaign_id" => $camp_id_ano,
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
                  CURLOPT_POSTFIELDS =>$data_campaign_id,
                  CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                    "Authorization: Bearer ".$token_datas
                    ),
                  ));

                $response_ques = curl_exec($curl);

                curl_close($curl);
                $questionDatas = json_decode($response_ques);

                $questionData=isset($questionDatas->all_question)? $questionDatas->all_question : '';
                //dd($questionData);
                $countArray = count($questionData);
                
                $questionDataJson = json_encode($questionData);
                // $response_addParticipate=123;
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
          CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCampaignQuestionInfo",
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


         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

if ($user_role=='surveyer') {
  //dd(21);

      ///////////////////SURVEYER Profile Section//////////////////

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


      ///////////////////TO DO(nije participate add kore)---History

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

///////////////////Participate Profile Section//////////////////

if ($user_role=='participate' || $user_role=='requester') {
  //dd(21);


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


        ///////////////////TO Lancer(Participate)----History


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


      ///////////////////TO Lancer(Participate)-----History


            $data_push = json_encode([
                "accessinfo"=>[
                  "imei_no"=>"532334",
                  "token"=>$token_datas
                ]
              ]);

            $PushHistory= CurlApiSystem::getRequestApi('getPushHistory', $data_participateLancerHistory, $token_datas);
            $data['PushHistory_all_content']=isset($PushHistory->push_history_info->data)? $PushHistory->push_history_info->data :'';


        $data['headerActive']='profileActive';
       // dd($data);
        return view('frontend.pages.profile', $data);

    }


    public function show_detailse(Request $request){

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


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
                  $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getParticipateQuestionAnswerInfo",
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

                $LancerHistory_detail = json_decode($response);

                $LancerHistory_details=isset($LancerHistory_detail->question_answer_info)? $LancerHistory_detail->question_answer_info : '';
                $LancerHistory_det=isset($LancerHistory_detail->campaign_info)? $LancerHistory_detail->campaign_info : '';
                //dd($LancerHistory_det);
                //$role=12;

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


                  $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getSurveyerAllContentCountdown",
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
                    //echo $response;


                $LancerHistory_detail = json_decode($response);

                $result_numberOfQuestions=isset($LancerHistory_detail->numberOfQuestions)? $LancerHistory_detail->numberOfQuestions : '';
                $result_all_content=isset($LancerHistory_detail->all_content)? $LancerHistory_detail->all_content : '';
                $role=11;
                //dd($L_details);

              $temps =  strval(  view( 'table_template', compact('result_numberOfQuestions','result_all_content','role' ) ));
               return response()->json( $temps );
            # code...
        }
         
    }




    public function home(Request $request)
    {

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

         //dd($datas2);


        $data_var = json_encode(array(
              "userinfo"  =>  array(   
              "participate_mobile" => $request->participate_mobile,
           )));

            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryInfo",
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
            
            $datas = json_decode($response);

            $datas2=isset($datas->categoryinfo)? $datas->categoryinfo : '';
            //dd($datas2);

/////////////SLIDER START
        
        $data_slider = json_encode(array(
              "userinfo"  =>  array(   
              "participate_mobile" => $request->participate_mobile,
           )));

            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCampaignDetails",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS =>$data_slider,
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                ),
              ));

            $response_slider = curl_exec($curl);

            curl_close($curl);
            
            $datas_slider = json_decode($response_slider);

            $result_slider=isset($datas_slider->campaign_info)? $datas_slider->campaign_info : '';
            //dd($result_slider);

/////////////SLIDER END

/////////////NEWS START
        
        $data_news = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ]
            ]);

            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getNewsInfo",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS =>$data_news,
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                ),
              ));

            $response_news = curl_exec($curl);

            curl_close($curl);
            
            $datas_news = json_decode($response_news);

            $result_news=isset($datas_news->news_info)? $datas_news->news_info : '';
            //dd($result_news);
            $headerActive='homeActive';

///////////// NEWS END

        $data['page_title'] = $this->page_title;
        return view('home', compact('datas2','data','result_slider','result_news','headerActive'));
    }
    /**
     * Survey Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */


    # TESTING survey_index()--->

    public function survey_index()
    {

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

        // Telecom Category START

            $data_Telec = json_encode(array(
              "categoryinfo"  =>  array(   
              "category_id" => 1,
            )));

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_Telec,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Telecom_ = json_decode($response);
            $data_Telecom=$data_Telecom_->campaign_info;
        
           // Telecom Category END

        // FOOD Category START

            $data_Food = json_encode(array(
              "categoryinfo"  =>  array(   
              "category_id" => 2,
            )));

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_Food,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                  "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Food_ = json_decode($response);
            $data_Food=$data_Food_->campaign_info;
        
           // FOOD Category END




        // SPORTS Category START

            $data_Sports = json_encode(array(
              "categoryinfo"  =>  array(   
              "category_id" => 3,
            )));

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_Sports,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                  "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Sports_ = json_decode($response);
            $data_Sports=$data_Sports_->campaign_info;
        
           // SPORTS Category END

        // LifeStyle Category START

            $data_Lifestyle = json_encode(array(
              "categoryinfo"  =>  array(   
              "category_id" => 4,
            )));

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_Lifestyle,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                  "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Lifestyle_ = json_decode($response);
            $data_LifeStyle=$data_Lifestyle_->campaign_info;
        //dd($data_LifeStyle);
           // LifeStyle Category END

        // Entertainment Category START

            $data_Entertaint = json_encode(array(
              "categoryinfo"  =>  array(   
              "category_id" => 6,
            )));

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_Entertaint,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                  "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Entertainment_ = json_decode($response);
            $data_Entertainment=$data_Entertainment_->campaign_info;
        //dd($data_Entertainment);
           // Entertainment Category END

        // Fun Category START

            $data_Fun = json_encode(array(
              "categoryinfo"  =>  array(   
              "category_id" => 5,
            )));

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_Fun,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                  "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Fun_ = json_decode($response);
            $data_Fun=$data_Fun_->campaign_info;
        //dd($data_Fun);
           // Fun Category END


/////////////Category Count START

        

            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryInfo",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                ),
              ));

            $response = curl_exec($curl);

            curl_close($curl);
            
            $datas = json_decode($response);

            $get_category=$datas->categoryinfo;
            //dd($datas2);
        $is_visited=[]; 
        ///////////// Category Count END
        
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.survey' , compact('data','data_Telecom','data_Food','data_Sports','data_LifeStyle','data_Entertainment','get_category','data_Fun','is_visited'));
    }


        public function survey_index_login(Request $request)
    {

      $categoryName = $request->category_name;
        $data['categoryName'] = $categoryName;
         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

         /////////////Category Count START
            
         $datas = CurlApiSystem::getRequestApi('getCategoryInfo',null, $token_datas);
         $catrgories = isset($datas->categoryinfo)? $datas->categoryinfo : '';
         $data['categories']= $catrgories;
      
///////////// Category Count END


        // Category START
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
           // Category END




            $surveyer_mobile=Session::get('user_mobile');
            $user_role=Session::get('user_role');

          if ($user_role=='surveyer') {


                  // TO-DO Category START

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


/////Campain List Start
        // TO-DO Category START

            $data_getCamp = json_encode(array(
              "userinfo"  =>  array(   
              "participate_mobile" => $surveyer_mobile,
            )));
            
            $data_getCamp_ = CurlApiSystem::getRequestApi('getCampaignParticipateInfo',$data_getCamp, $token_datas);
            $result_ParticipateInfo=isset($data_getCamp_->campaign_participate_info)? $data_getCamp_->campaign_participate_info :'';
            $data['result_ParticipateInfo'] = $result_ParticipateInfo;

// if ($result_ParticipateInfo!="There are no participate campaign info") {
if (!empty($result_ParticipateInfo)) {
  # code...

          $is_visited=[]; 
            foreach ($result_ParticipateInfo as $key) {
                array_push( $is_visited, $key->campaign_id);
              }

              $data['is_visited'] = $is_visited;
 }   



      // TO-DO Category END
//////Campain List End


              /////////////SLIDER START
        
        $data_slider = json_encode(array(
              "userinfo"  =>  array(   
              "participate_mobile" => $request->participate_mobile,
           )));

          $datas_slider= CurlApiSystem::getRequestApi('getCampaignDetails', $data_slider, $token_datas);
          $data['result_slider']=isset($datas_slider->campaign_info)? $datas_slider->campaign_info : '';

/////////////SLIDER END


        $data['headerActive']='surveyActive';
        $data['page_title'] = $this->page_title;
        //  dd($data);
        return view('frontend.pages.survey', $data);
    }


        public function todo_index(Request $request)
    {


        $data['headerActive']='todoActive';
        $data['page_title'] = $this->page_title;
        //  dd($data);
        return view('frontend.pages.todo', $data);
    }
    /**
     * News Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function news_index()
    {

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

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
       /////////////////////////////////

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

            $data = json_encode([
              "accessinfo"=>[
                "imei_no"=>"532334",
                "token"=>$token_datas
              ]
            ]);


            $curl = curl_init();

              curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getGiftInfo",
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

            
            $data_res = json_decode($response);
            $data_result_gift=$data_res->gift_info;
        



        //$data['page_title'] = $this->page_title;

        return view('frontend.pages.rewardPage' , compact('data_result_gift'));

        // $data['page_title'] = $this->page_title;
        // return view('frontend.pages.rewardPage' , $data);
    }

    public function reward_page(Request $request)
    {

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');

            $data_Telec = json_encode(array(
              "userinfo"  =>  array(   
              "participate_mobile" => $mobile,
            )));

            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getParticipateLevel",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_Telec,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Tele = json_decode($response);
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


    /////////////Gift History////////////////////

            $data_gift_histry = json_encode([
              "userinfo"=>[
                "participate_mobile"=>$mobile,
              ]
            ]);


            $curl = curl_init();

              curl_setopt_array($curl, array(
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getParticipateGiftHistory",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_gift_histry,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                  "Authorization: Bearer ".$token_datas
                  ),
                ));
                

            $response_gift_histry = curl_exec($curl);

            curl_close($curl);

            
            $data_response_gift_histry = json_decode($response_gift_histry);

            if(property_exists($data_response_gift_histry,'errors')){
              $data_gift_history=null;
              $data['data_gift_history']=null;
            }else{
              $data['data_gift_history']=isset($data_response_gift_histry->gift_history_info->data)? $data_response_gift_histry->gift_history_info->data : '';

            }

      

        $data['headerActive']='rewardActive';

        return view('frontend.pages.reward' , $data);

        // return view('frontend.pages.reward' , compact('data_result_gift','data_Level','data_Tele','data_gift_history','data'));
    }
    /**
     * SurveyDetails_ Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveydetails_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveydetails' , $data);
    }
    /**
     * SurveyQuestion_ Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyquestion_index()
    {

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

    }
    /**
     * surveynewsdetails Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveynewsdetails_index($id)
    {
        $tokenValues = $this->getToken();
        $token_data = json_decode($tokenValues);
        $token_datas=$token_data->token;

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
    /**
     * surveyer_login Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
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

        $data['page_title'] = $this->page_title;
        // return view('frontend.pages.surveyer_signUp' , $data);
        
        return view('frontend.pages.surveyer_signUp' , compact('mobile','data'));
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


    public function giftClaim($mbl,$gift_id,$typ){
      
//dd(12);
         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

         $mbl=$mbl;
         $gift_id=$gift_id;

          //dd($user_role,$mobile);
              $data_q = json_encode(array(
              "userinfo"  =>  array(   
              "participate_mobile" => $mbl,
              "request_gift_id" => $gift_id,
              "earn_paid_description" => 'hello'
           )));

//dd($data_q);
                $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getParticipateGiftClaim",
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

                $response_gift = curl_exec($curl);

                curl_close($curl);

              $result_giftClaim = json_decode($response_gift);

              if(property_exists($result_giftClaim,'success')){

                  $successmessage = isset($result_giftClaim->success->successMessage)? $result_giftClaim->success->successMessage : '';
                  return redirect('reward')->with('success', $successmessage);

              }elseif(property_exists($result_giftClaim,'errors'))
        
                  $errormessage = isset($result_giftClaim->errors->errorMessage)? $result_giftClaim->errors->errorMessage : '';
                  return redirect('reward')->with('errormessage', $errormessage);
              }

        return redirect("reward");
      }



    /**
     * Survey Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function survey_category()
    {

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

        # Category START
          $data_var = json_encode(array(
                "userinfo"  =>  array(   
                "category" => 'all',
             )));

            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryInfo",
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
                CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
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









}
