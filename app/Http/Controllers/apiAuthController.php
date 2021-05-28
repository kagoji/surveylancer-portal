<?php

namespace App\Http\Controllers;
use App\CurlApiSystem;
use Auth;
use Illuminate\Http\Request;
use Session;
use Exception;
use Cookie;
use Illuminate\Support\Facades\Log;

class apiAuthController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private function getToken(){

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


              Log::info('APiAuthTokenCheck: '.json_encode($token_data));
              $token_datas=isset($token_data->token)?$token_data->token:'';

              if(empty($token_datas))
                return "false";
              
              Session::put('token_datas',$token_datas);
              return $token_datas;

        }catch(Exception $e){

            return "false";
        }
    }



    private function checkLogin($mobile,$password)
    {

         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }


        $data = json_encode(array(
            "userinfo"  =>  array(   
            "user_mobile" => $mobile, 
            "password" => $password 
           )));

        $curl = curl_init();

          curl_setopt_array($curl, array(
          CURLOPT_URL => "https://cms.surveylancer.com/api/v2/surveyLogin",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS => $data,
          CURLOPT_HTTPHEADER => array(
            "Content-Type: application/json",
            "Authorization: Bearer ".$token_datas
            ),
          ));


          $response = curl_exec($curl);
              if(curl_errno($curl)){
                  return view('frontend.pages.404');
              }
              curl_close($curl);

        return $response;

    }


    public function index(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        $user_type = $request->user_type;
        $mobile = $request->mobile;
        $password = $request->password;


       $loginValRaw = $this->checkLogin($mobile,$password);
       $loginVal = json_decode($loginValRaw);

     //  dd($loginVal);
       

      if (!isset($loginVal->success)) {
          Log::info('LoginObjectCheck: '.json_encode($loginVal));
          return redirect('surveyer_login')->with('errormessage', "Something went wrong.");
      }       
      

      if(property_exists($loginVal,'success')){
        Log::info('LoginSuccess: '.json_encode($loginVal));
          $user = json_encode(array(
             "user_type"  =>  $user_type,
             "mobile"  =>  $mobile 
          ));

            $user_role=$loginVal->logininfo->user_role;
          
            $loginData = $loginVal->logininfo; 
                Session::put('hasLogin','Yes');
                Session::put('id',$loginData->id);
                Session::put('name',$loginData->name);
                Session::put('email',$loginData->email);
                Session::put('user_mobile',$loginData->user_mobile);
                Session::put('district',$loginData->district);
                Session::put('nid',$loginData->nid);
                Session::put('user_role',$loginData->user_role);
                Session::put('surveyer_id',$loginData->surveyer_id);
                Session::put('requester_id',$loginData->requester_id);

            #Start: submit

            $sessionData = session::get('question_array');

            if($sessionData != null){

                for ($i=0; $i <count($sessionData) ; $i++) { 

                  $data_a = json_encode(
                    [
                      "userinfo"=>[
                        "participate_mobile"=>$mobile
                      ],
                      "campaigninfo"=>[
                        "disclose_name"=>0,
                        "campaign_id"=>$sessionData[$i]['campaign_id'],
                        "permission_for_analysis"=>1,
                        // "campaign_participate_longitude"=>null,
                        // "campaign_participate_latitude"=>null
                      ],
                      "questionanswerinfo"=>[
                        "question_position"=>$sessionData[$i]['question_position'],
                        "question_answer_title"=>$sessionData[$i]['question_answer_title'],
                        "question_option_1"=>$sessionData[$i]['question_option_1'],
                        "question_option_2"=>$sessionData[$i]['question_option_2'],
                        "question_option_3"=>$sessionData[$i]['question_option_3'],
                        "question_option_4"=>$sessionData[$i]['question_option_4'],

                        "question_option_new"=>null
                      ]
                    ]);

                  $questionDatas= CurlApiSystem::getRequestApi('participateQuestionAnswerStore', $data_a, $token_datas);

              }

                    session::put('question_array', '');

                ////////Start: Success or failure message show

                if(is_object($questionDatas)){}else{
                  Session::put('token_datas',null);
                  return redirect('surveyer_login')->with('errormessage', "Something went wrong.");
                }
            
                if(property_exists($questionDatas,'success')){
                    $successmessage = isset($questionDatas->success->successMessage)? $questionDatas->success->successMessage : '';
                    return redirect('survey')->with('success', $successmessage);
              
                }elseif(property_exists($questionDatas,'errors')){
                      Session::put('token_datas',null);
                      $errormessage = isset($questionDatas->errors->errorMessage)? $questionDatas->errors->errorMessage : '';
                    return redirect('survey')->with('errormessage', $errormessage);
                }else{

                }

              #END:submit
            }else{
                    if ( \Session::has('pre_login_url') ){

                        $url = \Session::get('pre_login_url');
                        \Session::forget('pre_login_url');
                        //dd($url);
                        $successmessage = isset($loginVal->success->successMessage)? $loginVal->success->successMessage : '';
                        
                       // if ($url=="https://surveylancer.com/surveyer_login") {
                          return redirect('profile')->with('success', $successmessage);
                       // }else{
                        //  return \Redirect::to($url)->with('success', $successmessage);
                      //  }
                    
                    }
                }

      }else{

            Session::put('token_datas',null);
            $errormessage = isset($loginVal->errors->errorMessage)? $loginVal->errors->errorMessage : '';
            Log::info('LoginFailed: '.json_encode($loginVal));
            return redirect('surveyer_login')->with('errormessage', $errormessage);
      }

    }

    public function logout()
    {
        Session::put('hasLogin','No');
        Session::put('id','');
        Session::put('name','');
        Session::put('email','');
        Session::put('user_mobile','');
        Session::put('district','');
        Session::put('nid','');
        Session::put('user_role','');
        Session::put('surveyer_id','');
        Session::put('requester_id','');
        Session::put('publisher_id','');

        \Session::forget('pre_login_url');
         
         return redirect('home')->with('errormessage', "Successfully logout.");
    }


    public function checkSignUp(Request $request)
    {
      
         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

          if ($request->surveyer_type=='yes') {
              
              $surveyer_signUp = json_encode(array(
                  "userinfo"  =>  array(   
                  "surveyer_name" => $request->surveyer_name, 
                  "surveyer_mobile" => $request->surveyer_mobile, 
                  "surveyer_email" => $request->surveyer_email, 
                  "surveyer_age" => $request->surveyer_age, 
                  "surveyer_join_date" => $request->surveyer_join_date, 
                  "surveyer_district" => $request->surveyer_district, 
                  "surveyer_post_code" => $request->surveyer_post_code, 
                  "surveyer_address" => $request->surveyer_address, 
                  "surveyer_nid" => $request->surveyer_nid, 
                  "surveyer_gender" => $request->surveyer_gender, 
                  "surveyer_religion" => $request->surveyer_religion, 
                  "surveyer_occupation" => $request->surveyer_occupation, 
                  "surveyer_zone" => $request->surveyer_zone, 
                  "password" => $request->password,
                  "publisher_id" =>Session::get('publisher_id'), 
               )));

              $response_signup= CurlApiSystem::getRequestApi('surveyerRegistration', $surveyer_signUp, $token_datas);

               \Session::forget('publisher_id');

                if(isset($response_signup->success)) {
                  $successmessage = isset($response_signup->success->successMessage)? $response_signup->success->successMessage : 'Successfully Signup.';

                    Session::put('hasLogin','Yes');
                    Session::put('id',$response_signup->surveyerinfo->id);
                    Session::put('name',$response_signup->surveyerinfo->surveyer_name);
                    Session::put('user_role','surveyer');
                    Session::put('user_mobile',$response_signup->surveyerinfo->surveyer_mobile);

                  return redirect('profile')->with('success', $successmessage);
                }


                if(isset($response_signup->errors)){
                  // Session::flash('conf_msg','Invalid Sign Up');
                  Session::put('token_datas',null);
                  $errormessage = isset($response_signup->errors->errorMessage)? $response_signup->errors->errorMessage : 'Invalid Sign Up';
                  return redirect()->back()->with('errormessage', $errormessage);
                }
          }
        
          if ($request->surveyer_type=='no') {

                $participate_registration = json_encode(array(
                  "userinfo"  =>  array(   
                  "participate_name" => $request->surveyer_name, 
                  "participate_mobile" => $request->surveyer_mobile, 
                  "participate_email" => $request->surveyer_email, 
                  "participate_age" => $request->surveyer_age, 
                  "participate_district" => $request->surveyer_district, 
                  "participate_post_code" => $request->surveyer_post_code, 
                  "participate_address" => $request->surveyer_address, 
                  "participate_nid" => $request->surveyer_nid, 
                  "participate_gender" => $request->surveyer_gender, 
                  "participate_religion" => $request->surveyer_religion, 
                  "participate_occupation" => $request->surveyer_occupation, 
                  "participate_zone" => $request->surveyer_zone, 
                  "password" => $request->password,
                  "publisher_id" =>Session::get('publisher_id'),
               )));


              $result_participate_signup= CurlApiSystem::getRequestApi('participateProfileUpdate', $participate_registration, $token_datas);
         
              \Session::forget('publisher_id');

              Session::put('hasLogin','Yes');
              Session::put('user_role','participate');
              Session::put('user_mobile',$request->surveyer_mobile);

          #Start: submit

            $sessionData = session::get('question_array');
            if($sessionData != null){

            for ($i=0; $i <count($sessionData) ; $i++) { 

                $submit_session_data = json_encode(
                  [
                    "userinfo"=>[
                      "participate_mobile"=>$request->surveyer_mobile,
                    ],
                    "campaigninfo"=>[
                      "disclose_name"=>0,
                      "campaign_id"=>$sessionData[$i]['campaign_id'],
                      "permission_for_analysis"=>1,
                      // "campaign_participate_longitude"=>null,
                      // "campaign_participate_latitude"=>null
                    ],
                    "questionanswerinfo"=>[
                      "question_position"=>$sessionData[$i]['question_position'],
                      "question_answer_title"=>$sessionData[$i]['question_answer_title'],
                      "question_option_1"=>$sessionData[$i]['question_option_1'],
                      "question_option_2"=>$sessionData[$i]['question_option_2'],
                      "question_option_3"=>$sessionData[$i]['question_option_3'],
                      "question_option_4"=>$sessionData[$i]['question_option_4'],

                      "question_option_new"=>null
                    ]
                  ]);

                $questionDatas= CurlApiSystem::getRequestApi('participateQuestionAnswerStore', $submit_session_data, $token_datas);

            }

              session::put('question_array', '');
              #end:submit

                    if ( \Session::has('pre_login_url') ){

                      $successmessage ='Successfully Signup.';

                        $url = \Session::get('pre_login_url');
                        \Session::forget('pre_login_url');
                        
                        if ($url=="https://surveylancer.com/surveyer_login") {
                            return redirect('profile')->with('success', $successmessage);
                        }else{
                            #//return \Redirect::to($url)->with('success', $successmessage);
                            return redirect('profile')->with('success', $successmessage);
                        }
                    }

                    return redirect("profile")->with('message','Profile updated successfully.');

              }else{
                
                  if(isset($result_participate_signup->success)) {
                    $successmessage = isset($result_participate_signup->success->successMessage)? $result_participate_signup->success->successMessage : 'Successfully Signup.';
                    return redirect('profile')->with('success', $successmessage);
                  }
                  if(isset($result_participate_signup->errors)){
          
                    Session::put('token_datas',null);
                    $errormessage = isset($result_participate_signup->errors->errorMessage)? $result_participate_signup->errors->errorMessage : 'Invalid Sign Up';
                    return redirect()->back()->with('errormessage', $errormessage);
                  }
              }
          
          return redirect("profile")->with('message','Profile updated successfully.');

      }

    }


    public function api_passwordchange_index(Request $request)
    {
      
         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }


          $pass_match=strcmp("$request->password","$request->confirm_password");

          if ($pass_match!=0) {
              //dd(22);
              $data['user_mobile']=$request->user_mobile;
              $data['errormessage']='wrong otp';
              return view('frontend.pages.forgotpassword' , $data);
          }

          $pass_change = json_encode(array(
              "userinfo"  =>  array(   
              "user_mobile" => $request->user_mobile, 
              "password" => $request->password, 
              "confirm_password" => $request->confirm_password,
           )));


          $response_passwordChange= CurlApiSystem::getRequestApi('passwordChange', $pass_change, $token_datas);
            
            if(!$response_passwordChange){
                
                $data['user_mobile']=$request->user_mobile;
                $data['errormessage']='wrong otp';

                return view('frontend.pages.forgotpassword' , $data);
            }

            if(property_exists($response_passwordChange,'success')){
              $successmessage = isset($response_passwordChange->success->successMessage)? $response_passwordChange->success->successMessage : '';
              return redirect('surveyer_login')->with('success', $successmessage);

            }else{

              $mobile=base64_encode($request->user_mobile);
              $data['mobile']=$mobile;

                $errormessage = isset($response_passwordChange->errors->errorMessage)? $response_passwordChange->errors->errorMessage : '';
                Session::put('token_datas',null);
                return redirect()->away('/forgotpassword/'.$mobile)->with('errormessage', $errormessage);
            }

      }

    public function profileUpdate(Request $request)
    {
      
         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

         $mobile=$request->surveyer_mobile;
         $user_role=$request->surveyer_type;

          if ($request->surveyer_type=='surveyer') {


            if (filter_var($request->surveyer_email, FILTER_VALIDATE_EMAIL)) {
              $email=$request->surveyer_email;
              $message="Profile updated successfully.";
            } else {
              $email='';
              $message="Invalid email format.";
            }


              $profile_update_surveyer = json_encode(array(
                  "userinfo"  =>  array(   
                  "surveyer_name" => $request->surveyer_name, 
                  "surveyer_mobile" => $request->surveyer_mobile, 
                  "surveyer_email" => $request->surveyer_email, 
                  "surveyer_age" => $request->surveyer_age, 
                  "surveyer_district" => $request->surveyer_district, 
                  "surveyer_post_code" => $request->surveyer_post_code, 
                  "surveyer_address" => $request->surveyer_address, 
                  "surveyer_nid" => $request->surveyer_nid, 
                  "surveyer_gender" => $request->surveyer_gender, 
                  "surveyer_religion" => $request->surveyer_religion, 
                  "surveyer_occupation" => $request->surveyer_occupation, 
                  "surveyer_zone" => $request->surveyer_zone, 
                  "surveyer_school" => $request->surveyer_school, 
                  "surveyer_collage" => $request->surveyer_collage,
                  "participate_university" => $request->surveyer_university, 
                  "participate_company" => $request->surveyer_company_name, 
                  "participate_designation" => $request->surveyer_company_designation, 
                  "participate_family_member" => $request->surveyer_family_member, 
                  "participate_family_details" => $request->surveyer_family_details, 

               )));

            $result_response_surv_profile= CurlApiSystem::getRequestApi('surveyerUpdate', $profile_update_surveyer, $token_datas);

          }
        
          if ($request->surveyer_type=='participate') {


            if (filter_var($request->surveyer_email, FILTER_VALIDATE_EMAIL)) {
              $email=$request->surveyer_email;
              $message="Profile updated successfully.";
            } else {
              $email='';
              $message="Invalid email format.";
            }
            
                $profile_update_participate= json_encode(array(
                  "userinfo"  =>  array(   
                  "participate_name" => $request->surveyer_name, 
                  "participate_mobile" => $request->surveyer_mobile, 
                  "participate_email" => $email,
                  "participate_age" => $request->surveyer_age, 
                  "participate_date_of_birth" => $request->surveyer_age, 
                  "participate_district" => $request->surveyer_district, 
                  "participate_post_code" => $request->surveyer_post_code, 
                  "participate_address" => $request->surveyer_address, 
                  "participate_nid" => $request->surveyer_nid, 
                  "participate_gender" => $request->surveyer_gender, 
                  "participate_religion" => $request->surveyer_religion, 
                  "participate_occupation" => $request->surveyer_occupation, 
                  "participate_zone" => $request->surveyer_zone, 
                  "participate_school" => $request->surveyer_school, 
                  "participate_collage" => $request->surveyer_collage,
                  "participate_university" => $request->surveyer_university, 
                  "participate_company" => $request->surveyer_company_name, 
                  "participate_designation" => $request->surveyer_company_designation, 
                  "participate_family_member" => $request->surveyer_family_member, 
                  "participate_family_details" => $request->surveyer_family_details,
                  
               )));

              $result_participate_signup= CurlApiSystem::getRequestApi('participateProfileUpdate', $profile_update_participate, $token_datas);
          }

        return redirect("profile")->with('message',$message);
      }

    public function profileImageUpdated(Request $request)
    {
      
         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

         //$mobile=$request->surveyer_mobile;

          $profile_image_update= json_encode(array(
                  "userinfo"  =>  array(   
                  "user_image" => $request->user_image, 
                  "mobile" => $request->mobile,
                  
               )));
//dd($profile_image_update);
          $result_participate_signup= CurlApiSystem::getRequestApi('webUserImageUpload', $profile_image_update, $token_datas);
         // dd($result_participate_signup);


// "https://cms.surveylancer.com/api/v2/webUserImageUpload";

        return redirect("profile")->with('message',$message);
      }


    public function participateQuestionAnswerStore(Request $request)
    {
        
         $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

          $surveyer_mobile=$request->surveyer_mobile;
          $participate_mobile=$request->participate_mobile;
          $disclose_name=$request->is_disclose;
          $campaign_id=$request->campaign_id;


      try{

        $count=$_POST['count'];

        $q_option1='';
        $q_option2='';
        $q_option3='';
        $q_option4='';

        $x=1;
        while($x <= $count) {
        if(!empty($_POST[$x])) {

      
         if(sizeof($_POST[$x])>2){
          
             $q_position=$_POST[$x][0];
             $q_title=$_POST[$x][1];
             $ans_str=$_POST[$x][2];


              if(sizeof($_POST[$x])==3){
                      $ans_str_1=$_POST[$x][2];

                      $q_option1='';
                    $q_option2='';
                    $q_option3='';
                    $q_option4='';

                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }
           }

                       
           if(sizeof($_POST[$x])==4){
                      $ans_str_1=$_POST[$x][2];
                      $ans_str_2=$_POST[$x][3];
                     
                    $q_option1='';
                    $q_option2='';
                    $q_option3='';
                    $q_option4='';
                      
                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }

                 if(explode("_",$ans_str_2)[1]==1){ $q_option1=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==2){ $q_option2=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==3){ $q_option3=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==4){ $q_option4=explode("_",$ans_str_2)[0]; }
                      
              
           }
           if(sizeof($_POST[$x])==5){

                $q_option1='';
                $q_option2='';
                $q_option3='';
                $q_option4='';


                     $ans_str_1=$_POST[$x][2];
                     $ans_str_2=$_POST[$x][3];
                     $ans_str_3=$_POST[$x][4];
                 
                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }

                 if(explode("_",$ans_str_2)[1]==1){ $q_option1=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==2){ $q_option2=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==3){ $q_option3=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==4){ $q_option4=explode("_",$ans_str_2)[0]; }

                 if(explode("_",$ans_str_3)[1]==1){ $q_option1=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==2){ $q_option2=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==3){ $q_option3=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==4){ $q_option4=explode("_",$ans_str_3)[0]; }
           }
          
           if(sizeof($_POST[$x])==6){

                $q_option1='';
                $q_option2='';
                $q_option3='';
                $q_option4='';

                      $ans_str_1=$_POST[$x][2];
                      $ans_str_2=$_POST[$x][3];
                      $ans_str_3=$_POST[$x][4];
                      $ans_str_4=$_POST[$x][5];


                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }

                 if(explode("_",$ans_str_2)[1]==1){ $q_option1=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==2){ $q_option2=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==3){ $q_option3=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==4){ $q_option4=explode("_",$ans_str_2)[0]; }

                 if(explode("_",$ans_str_3)[1]==1){ $q_option1=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==2){ $q_option2=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==3){ $q_option3=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==4){ $q_option4=explode("_",$ans_str_3)[0]; }

                  if(explode("_",$ans_str_4)[1]==1){ $q_option1=explode("_",$ans_str_4)[0]; }
                 if(explode("_",$ans_str_4)[1]==2){ $q_option2=explode("_",$ans_str_4)[0]; }
                 if(explode("_",$ans_str_4)[1]==3){ $q_option3=explode("_",$ans_str_4)[0]; }
                 if(explode("_",$ans_str_4)[1]==4){ $q_option4=explode("_",$ans_str_4)[0]; }
           }


             //print_r($_POST[$x]);
             
              //if($_POST[$x][2]){$q_option1=$_POST[$x][2]; }else{$q_option1='NULL';}
              //if($_POST[$x][3]){$q_option2=$_POST[$x][3]; }else{$q_option2='NULL';}
              //if($_POST[$x][4]){$q_option3=$_POST[$x][4]; }else{$q_option3='NULL';}
              //if($_POST[$x][5]){$q_option4=$_POST[$x][5]; }else{$q_option4='NULL';}


              $body='"questionanswerinfo":{
              "question_position":"'.$q_position.'",
              "question_answer_title":"'.$q_title.'",
              "question_option_1":"'.$q_option1.'",
              "question_option_2":"'.$q_option2.'",
              "question_option_3":"'.$q_option3.'",
              "question_option_4":"'.$q_option4.'",
              "question_option_new":"CT"
              }';

             // echo $body;
            
            $questionDatas= CurlApiSystem::QuestionSubmit($q_position, $q_title, $q_option1, $q_option2, $q_option3, $q_option4, $participate_mobile, $disclose_name, $campaign_id, $token_datas, $surveyer_mobile);

           }
          
         }
            $x++;
         }


              $message = "Completed";
              // $data['questionDatas']=$questionDatas;

              $data['message']=$message;
              $data['headerActive']='surveyActive';


          if(isset($questionDatas->success)? $questionDatas->success : ''){
                return redirect('survey/Telecom#SurveyCategoryWrap')->with('success', 'Successfully submited your opinion.');
          }else {

                Session::put('token_datas',null);
                return redirect('survey/Telecom#SurveyCategoryWrap')->with('errormessage', 'Missing or incorrect data, Sorry the requested resource does not exist.');
         }


      }catch(Exception $e){
            Session::put('token_datas',null);
            return redirect('survey/Telecom#SurveyCategoryWrap')->with('errormessage', 'Missing or incorrect data, Sorry the requested resource does not exist.');
        }          

    }



    public function resubmitQuestionAnswerStore(Request $request)
    {
        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }


        if ($request->question_optn) {

            if ($request->question_optn==$request->question_option_1) {
                $option_1=$request->question_option_1;
                $option_2=null; $option_3=null; $option_4=null;
            }
            elseif ($request->question_optn==$request->question_option_2) {
                $option_2=$request->question_option_2;
                $option_1=null; $option_3=null; $option_4=null;
            }
            elseif ($request->question_optn==$request->question_option_3) {
                $option_3=$request->question_option_3;
                $option_1=null; $option_2=null; $option_4=null;
            }
            elseif ($request->question_optn==$request->question_option_4) {
                $option_4=$request->question_option_4;
                $option_1=null; $option_2=null; $option_3=null;
            }
      
            # Start submit

          $data = json_encode(
            [
 
              "userinfo"=>[
                "participate_mobile"=>$request->participate_mobile
              ],
              "campaigninfo"=>[
                "disclose_name"=>$request->is_disclose,
                "campaign_id"=>$request->campaign_id,
                "permission_for_analysis"=>1,
                // "campaign_participate_longitude"=>null,
                // "campaign_participate_latitude"=>34432432
              ],
              "questionanswerinfo"=>[
                "question_position"=>$request->question_position,
                "question_answer_title"=>$request->question_answer_title,
                "question_option_1"=>$option_1,
                "question_option_2"=>$option_2,
                "question_option_3"=>$option_3,
                "question_option_4"=>$option_4,

                "question_option_new"=>null
              ]
             ]
            );

            $response_sendAns= CurlApiSystem::getRequestApi('participateQuestionAnswerStore', $data, $token_datas);

        }else{
        

          $data = json_encode(
            [
 
              "userinfo"=>[
                "participate_mobile"=>$request->participate_mobile
              ],
              "campaigninfo"=>[
                "disclose_name"=>$request->is_disclose,
                "campaign_id"=>$request->campaign_id,
                "permission_for_analysis"=>1,
                // "campaign_participate_longitude"=>34432432,
                // "campaign_participate_latitude"=>34432432
              ],
              "questionanswerinfo"=>[
                "question_position"=>$request->question_position,
                "question_answer_title"=>$request->question_answer_title,
                "question_option_1"=>$request->question_option_1,
                "question_option_2"=>$request->question_option_2,
                "question_option_3"=>$request->question_option_3,
                "question_option_4"=>$request->question_option_4,

                "question_option_new"=>null
              ]
             ]
            );

            $response_sendAns= CurlApiSystem::getRequestApi('participateQuestionAnswerStore', $data, $token_datas);

        }

          $participate_mbl=$request->participate_mobile;



        ///// end submit/////////////////////////////////////////////////////////


         $questionDataJson = $request->questionDataJson;
        
         $questionData = json_decode($request->questionDataJson);
         $countArray = $request->countArray;
          $counter = $request->counter;
          if($counter>= $countArray){
            $questionData = '';
            $message = "Completed";
            $data['title_image']=null;
            return view('frontend.pages.surveyquestion',compact('questionData','questionDataJson','countArray','counter','message','response_sendAns','participate_mbl'));
          }

         // return view('frontend.pages.profile',compact('questionData','questionDataJson','countArray','counter','response_sendAns','participate_mbl'));

        $mobile=$request->participate_mobile;
        $user_role=$request->surveyer_type;
        //dd($user_role);
        return redirect("profile");

      }


    public function VisitorQuestionAnswerPage(){
      
      return redirect("survey");

    }

    public function VisitorQuestionAnswerSubmit(Request $request)
    {
      
        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

        $campaign_id=$request->campaign_id;
      
          $count=$_POST['count'];
            $q_option1='';
            $q_option2='';
            $q_option3='';
            $q_option4='';

          $x=1;
          while($x <= $count) {
          if(!empty($_POST[$x])) {

      
         if(sizeof($_POST[$x])>2){
          
             $q_position=$_POST[$x][0];
             $q_title=$_POST[$x][1];
             $ans_str=$_POST[$x][2];


              if(sizeof($_POST[$x])==3){
                      $ans_str_1=$_POST[$x][2];

                      $q_option1='';
                      $q_option2='';
                      $q_option3='';
                      $q_option4='';

                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }
           }

                       
           if(sizeof($_POST[$x])==4){
                      $ans_str_1=$_POST[$x][2];
                      $ans_str_2=$_POST[$x][3];

                     
                  $q_option1='';
                  $q_option2='';
                  $q_option3='';
                  $q_option4='';
                      
                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }

                 if(explode("_",$ans_str_2)[1]==1){ $q_option1=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==2){ $q_option2=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==3){ $q_option3=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==4){ $q_option4=explode("_",$ans_str_2)[0]; }
                      
              
           }
           if(sizeof($_POST[$x])==5){

                $q_option1='';
                $q_option2='';
                $q_option3='';
                $q_option4='';


                     $ans_str_1=$_POST[$x][2];
                     $ans_str_2=$_POST[$x][3];
                     $ans_str_3=$_POST[$x][4];
                 
                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }

                 if(explode("_",$ans_str_2)[1]==1){ $q_option1=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==2){ $q_option2=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==3){ $q_option3=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==4){ $q_option4=explode("_",$ans_str_2)[0]; }

                 if(explode("_",$ans_str_3)[1]==1){ $q_option1=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==2){ $q_option2=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==3){ $q_option3=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==4){ $q_option4=explode("_",$ans_str_3)[0]; }
           }
          
           if(sizeof($_POST[$x])==6){

                  $q_option1='';
                  $q_option2='';
                  $q_option3='';
                  $q_option4='';

                     
                      $ans_str_1=$_POST[$x][2];
                      $ans_str_2=$_POST[$x][3];
                      $ans_str_3=$_POST[$x][4];
                      $ans_str_4=$_POST[$x][5];


                 if(explode("_",$ans_str_1)[1]==1){ $q_option1=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==2){ $q_option2=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==3){ $q_option3=explode("_",$ans_str_1)[0]; }
                 if(explode("_",$ans_str_1)[1]==4){ $q_option4=explode("_",$ans_str_1)[0]; }

                 if(explode("_",$ans_str_2)[1]==1){ $q_option1=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==2){ $q_option2=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==3){ $q_option3=explode("_",$ans_str_2)[0]; }
                 if(explode("_",$ans_str_2)[1]==4){ $q_option4=explode("_",$ans_str_2)[0]; }

                 if(explode("_",$ans_str_3)[1]==1){ $q_option1=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==2){ $q_option2=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==3){ $q_option3=explode("_",$ans_str_3)[0]; }
                 if(explode("_",$ans_str_3)[1]==4){ $q_option4=explode("_",$ans_str_3)[0]; }

                  if(explode("_",$ans_str_4)[1]==1){ $q_option1=explode("_",$ans_str_4)[0]; }
                 if(explode("_",$ans_str_4)[1]==2){ $q_option2=explode("_",$ans_str_4)[0]; }
                 if(explode("_",$ans_str_4)[1]==3){ $q_option3=explode("_",$ans_str_4)[0]; }
                 if(explode("_",$ans_str_4)[1]==4){ $q_option4=explode("_",$ans_str_4)[0]; }
           }

              $body='"questionanswerinfo":{
              "question_position":"'.$q_position.'",
              "question_answer_title":"'.$q_title.'",
              "question_option_1":"'.$q_option1.'",
              "question_option_2":"'.$q_option2.'",
              "question_option_3":"'.$q_option3.'",
              "question_option_4":"'.$q_option4.'",
              "question_option_new":"CT"
              }';

            
          $questionDatas= CurlApiSystem::VisitorQuestionSubmit($q_position, $q_title, $q_option1, $q_option2, $q_option3, $q_option4, $campaign_id, $token_datas);

         }
        
       }
          $x++;
       } 

          $message = "Completed";

          $data['message']=$message;
          $data['headerActive']='surveyActive';
          $data['campaign_id']=$campaign_id;

          $data['title_image']=null;
          $data['numOfQuestion']=null;

          return view('frontend.pages.visitorSurvey', $data);

      }

    public function AnonymousQuestionAnswerStore(Request $request)
    {
      $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }


        ////  Start submit

          $data_anonymous_q_submit = json_encode(
            [
 
              "userinfo"=>[
                "participate_mobile"=>$request->participate_mobile
              ],
              "campaigninfo"=>[
                "disclose_name"=>$request->campaign_id,
                "campaign_id"=>$request->campaign_id,
                "permission_for_analysis"=>1,
                // "campaign_participate_longitude"=>34432432,
                // "campaign_participate_latitude"=>34432432
              ],
              "questionanswerinfo"=>[
                "question_position"=>$request->question_position,
                "question_answer_title"=>$request->question_answer_title,
                "question_option_1"=>$request->question_option_1,
                "question_option_2"=>$request->question_option_2,
                "question_option_3"=>$request->question_option_3,
                "question_option_4"=>$request->question_option_4,

                "question_option_new"=>null
              ]
             ]
            );

          $response_sendAns= CurlApiSystem::getRequestApi('participateQuestionAnswerStore', $data_anonymous_q_submit, $token_datas);

          $participate_mbl=$request->participate_mobile;

        ///// end submit/////////////////////////////////

          $questionDataJson = $request->questionDataJson;
        
          $questionData = json_decode($request->questionDataJson);
          $countArray = $request->countArray;
          $counter = $request->counter;

          if($counter>= $countArray){
            $questionData = '';
            $message = "Completed";

            $data['title_image']=null;
            return view('frontend.pages.surveyquestion',compact('questionData','questionDataJson','countArray','counter','message','response_sendAns','participate_mbl'));
          }
        
        $data['title_image']=null;
         return view('frontend.pages.surveyquestion',compact('questionData','questionDataJson','countArray','counter','response_sendAns','participate_mbl'));

      }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function AnonymousStoreFunction()
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          $token_datas = $this->getToken(); }

      $sessionData = session::get('question_array');

      if($sessionData != null){
        
        for ($i=0; $i <count($sessionData) ; $i++) { 

          $data_anonymous = json_encode(
            [
              "accessinfo"=>[
                "imei_no"=>532334,
                "token"=>$token_datas
              ],
              "campaigninfo"=>[
                  "campaign_id"=>$sessionData[$i]['campaign_id'],
                  "permission_for_analysis"=>1,

              ],
              "questionanswerinfo"=>[
                  "question_position"=>$sessionData[$i]['question_position'],
                  "question_answer_title"=>$sessionData[$i]['question_answer_title'],
                  "question_option_1"=>$sessionData[$i]['question_option_1'],
                  "question_option_2"=>$sessionData[$i]['question_option_2'],
                  "question_option_3"=>$sessionData[$i]['question_option_3'],
                  "question_option_4"=>$sessionData[$i]['question_option_4'],

                "question_option_new"=>null
              ]
             ]
            );

            $submit_anonymous= CurlApiSystem::getRequestApi('anonymousQuestionAnswerStore', $data_anonymous, $token_datas);

        }

            session::put('question_array', '');

       }

        session::put('question_array', '');

        return redirect('home');

    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
