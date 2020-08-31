<?php

namespace App\Http\Controllers;
use App\CurlApiSystem;
use Auth;
use Illuminate\Http\Request;
use Session;
use Exception;
use Cookie;


class apiAuthController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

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



    private function checkLogin($mobile,$password){


         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

        //dd($user_type,$mobile,$password,$token_datas);
        $data = json_encode(array(
            "userinfo"  =>  array(   
            "user_mobile" => $mobile, 
            "password" => $password, 
           )));

        $curl = curl_init();

          curl_setopt_array($curl, array(
          CURLOPT_URL => "http://cms.surveylancer.com/api/v2/surveyLogin",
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

        curl_close($curl);
        //dd($response);
        return $response;

    }


    public function index(Request $request)
    {
       //  $tokenValRaw = $this->getToken();
       //  $tokenVal = json_decode($tokenValRaw);
       // $onlyToken = $tokenVal->token;

        $user_type = $request->user_type;
        $mobile = $request->mobile;
        $password = $request->password;


       $loginValRaw = $this->checkLogin($mobile,$password);
       $loginVal = json_decode($loginValRaw);
       
       //dd($user_role);
      
       if(property_exists($loginVal,'success')){
        $user = json_encode(array(
           "user_type"  =>  $user_type,
           "mobile"  =>  $mobile 
           ));
       // dd($user);


       $user_role=$loginVal->logininfo->user_role;

        // Auth::login($user);
          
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



      $sessionData = session::get('question_array');
      if($sessionData != null){
      
         //dd($sessionData);
         //foreach($sessionData as $data)
 
          $tokenValues = $this->getToken();
          $token_data = json_decode($tokenValues);
          $token_datas=$token_data->token;

        ////  Start submit
        
        for ($i=0; $i <count($sessionData) ; $i++) { 

            $data_a = json_encode(
              [
                "userinfo"=>[
                  "participate_mobile"=>$mobile
                ],
                "campaigninfo"=>[
                  "disclose_name"=>0,
                  "campaign_id"=>$sessionData[$i]['campaign_id'],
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
        
            if(property_exists($questionDatas,'success')){
                $successmessage = isset($questionDatas->success->successMessage)? $questionDatas->success->successMessage : '';
                return redirect('survey')->with('success', $successmessage);
          
            }elseif(property_exists($questionDatas,'errors')){
                  $errormessage = isset($questionDatas->errors->errorMessage)? $questionDatas->errors->errorMessage : '';
                return redirect('survey')->with('errormessage', $errormessage);
            }

        ////////End: Success or failure message show


        }


       }

        ////////Start: Success or failure message show

        session::put('question_array', '');

        if(property_exists($loginVal,'success')){
            $successmessage = isset($loginVal->success->successMessage)? $loginVal->success->successMessage : '';
            //return redirect('profile')->with('success', $successmessage);

            if ( \Session::has('pre_login_url') ){

                $url = \Session::get('pre_login_url');
                \Session::forget('pre_login_url');
                //dd($url);
                
                return \Redirect::to($url)->with('success', $successmessage);
            }


          }elseif(property_exists($loginVal,'errors')){
              $errormessage = isset($loginVal->errors->errorMessage)? $loginVal->errors->errorMessage : '';
              return redirect('surveyer_login')->with('errormessage', $errormessage);
          }

        ////////End: Success or failure message show

    }

    public function logout(){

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
         
         return redirect('home');
    }



    // private function checkSignUp($surveyer_name,$surveyer_mobile,$surveyer_email,$surveyer_age,$surveyer_join_date,$surveyer_district,$surveyer_post_code,$surveyer_address,$surveyer_nid,$surveyer_gender,$surveyer_religion,$surveyer_occupation,$surveyer_zone,$password){

    public function checkSignUp(Request $request){
      

         $tokenValues = $this->getToken();
         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

          if ($request->surveyer_type=='yes') {
              $data = json_encode(array(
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


                $curl = curl_init();

              curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/surveyerRegistration",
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
              $response_signup = json_decode($response);

               \Session::forget('publisher_id');

                if(isset($response_participate_signup->success)) {
                  $successmessage = isset($response_signup->success->successMessage)? $response_signup->success->successMessage : 'Successfully Signup. Please login to continue';


                    Session::put('hasLogin','Yes');
                    Session::put('id',$response_signup->surveyerinfo->id);
                    Session::put('name',$response_signup->surveyerinfo->surveyer_name);
                    Session::put('user_role','surveyer');
                    Session::put('user_mobile',$response_signup->surveyerinfo->surveyer_mobile);

                  return redirect('profile')->with('success', $successmessage);
                }


                if(isset($response_participate_signup->errors)){
        
                  // Session::flash('conf_msg','Invalid Sign Up');
                  $errormessage = isset($response_signup->errors->errorMessage)? $response_signup->errors->errorMessage : 'Invalid Sign Up';
                  return redirect()->back()->with('errormessage', $errormessage);
              }
          }
        
          if ($request->surveyer_type=='no') {
                $data_participate_registration = json_encode(array(
                  "userinfo"  =>  array(   
                  "participate_name" => $request->surveyer_name, 
                  "participate_mobile" => $request->surveyer_mobile, 
                  "participate_email" => $request->surveyer_email, 
                  "participate_age" => $request->surveyer_age, 
                  "participate_join_date" => $request->surveyer_join_date, 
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

//dd($data_participate_registration);


                $curl = curl_init();

              curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/participateRegistration",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS =>$data_participate_registration,
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                ),
              ));

              $response_participate_registration = curl_exec($curl);

              curl_close($curl);
 
              $response_participate_signup = json_decode($response_participate_registration);

               \Session::forget('publisher_id');

                if(isset($response_participate_signup->success)) {

                  $successmessage = isset($response_participate_signup->success->successMessage)? $response_participate_signup->success->successMessage : 'Successfully Signup. Please login to continue';

                    Session::put('hasLogin','Yes');
                    Session::put('id',$response_participate_signup->participateinfo->id);
                    Session::put('name',$response_participate_signup->participateinfo->participate_name);
                    Session::put('user_role','participate');
                    Session::put('user_mobile',$response_participate_signup->participateinfo->participate_mobile);

                    if ( \Session::has('pre_login_url') ){

                        $url = \Session::get('pre_login_url');
                        \Session::forget('pre_login_url');
                        return \Redirect::to($url)->with('success', $successmessage);
                    }



                  return redirect('profile')->with('success', $successmessage);

                }elseif(isset($response_participate_signup->errors)) {
        
                  $errormessage = isset($response_participate_signup->errors->errorMessage)? $response_participate_signup->errors->errorMessage : 'Invalid Sign Up';
                  return redirect()->back()->with('errormessage', $errormessage);
                  
                }

              // if(property_exists($response_participate_signup,'errors')){
        
              //     $errormessage = isset($response_participate_signup->errors->errorMessage)? $response_participate_signup->errors->errorMessage : 'Invalid Sign Up';
              //     return redirect('surveyer_signUp')->with('errormessage', $errormessage);
              // }
          }

      }



    public function api_passwordchange_index(Request $request){
      

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

          //dd($user_type,$mobile,$password);
              $data = json_encode(array(
                  "userinfo"  =>  array(   
                  "user_mobile" => $request->user_mobile, 
                  "password" => $request->password, 
                  "confirm_password" => $request->confirm_password,
               )));


                $curl = curl_init();

              curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/passwordChange",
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
              // dd($response);
              $response_passwordChange = json_decode($response);

             // dd($response_passwordChange);

              if(property_exists($response_passwordChange,'success')){
                $successmessage = isset($response_passwordChange->success->successMessage)? $response_passwordChange->success->successMessage : '';
                return redirect('forgotpassword')->with('success', $successmessage);
              }elseif(property_exists($result_giftClaim,'errors')){
                  $errormessage = isset($response_passwordChange->errors->errorMessage)? $response_passwordChange->errors->errorMessage : '';
                  return redirect('forgotpassword')->with('errormessage', $errormessage);
              }

              /*if(property_exists($response_passwordChange,'success')){
                
                  Session::flash('conf_msg_success','Password change successfully.');
                  return redirect('forgotpassword');
              }

              if(property_exists($response_passwordChange,'errors')){
        
                  Session::flash('conf_msg','Invalid Mobile Number.');
                  return redirect('forgotpassword');
              }*/
      


      }

    public function profileUpdate(Request $request){
      
//dd(k);
         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

         $mobile=$request->surveyer_mobile;
         $user_role=$request->surveyer_type;

          //dd($user_role,$mobile);
          if ($request->surveyer_type=='surveyer') {
              $data_surv = json_encode(array(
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
               )));

                $curl = curl_init();

                  curl_setopt_array($curl, array(
                  CURLOPT_URL => "http://cms.surveylancer.com/api/v2/surveyerUpdate",
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => "",
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS =>$data_surv,
                    CURLOPT_HTTPHEADER => array(
                      "Content-Type: application/json",
                      "Authorization: Bearer ".$token_datas
                      ),
                    ));

                $response_surv_profile = curl_exec($curl);

                curl_close($curl);

              $result_response_surv_profile = json_decode($response_surv_profile);

          }
        
          if ($request->surveyer_type=='participate') {
            //dd(456);
                $data_participate_registration = json_encode(array(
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
               )));


                $curl = curl_init();

              curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/participateProfileUpdate",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS =>$data_participate_registration,
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                ),
              ));

              $response_participate_registration = curl_exec($curl);

              curl_close($curl);
              // dd($response);
              $result_participate_signup = json_decode($response_participate_registration);
              //dd($result_participate_signup);            
          }


        return redirect("profile")->with('message','Profile updated successfully.');
      }


    public function profileImageUpdate(Request $request){
      
//dd(k);
         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

         $mobile=$request->surveyer_mobile;
         $user_role=$request->surveyer_type;
         $user_image =$request->file('surveyer_image');
         // $user_image=$request->surveyer_image;

dd($user_image);

    $data = $_POST;
    $data['api_token'] = $token_datas;
    if(isset($_FILES['image'])){
        // we have an image, get the image data
        // $data['user_image'] = base64_encode(file_get_contents($_FILES['user_image']['tmp_name']));
        $data['user_role'] = $user_role;
        $data['user_image'] = $user_image;
        $data['mobile'] = $mobile;
    }
    $json_data = json_encode($data);
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,"http://cms.surveylancer.com/api/v2/userImageUpload");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          
        'Content-Type: application/json',
        "Authorization: Bearer ".$token_datas,
        'Accept: application/json',                                                                            
        'Content-Length: ' . strlen($json_data))                                                                       
    ); 

    $api_result = curl_exec ($ch);
    // $api_result 'success' if successful!

    curl_close ($ch);
dd($api_result);


//           //dd($user_role,$mobile,$user_image);
//               $data_surv = json_encode(array(
//                   "user_image" => $request->surveyer_image, 
//                   "mobile" => $request->surveyer_mobile,
//                ));

// //dd($data_surv);
//                 $curl = curl_init();

//                   curl_setopt_array($curl, array(
//                   CURLOPT_URL => "http://cms.surveylancer.com/api/v2/userImageUpload",
//                   CURLOPT_RETURNTRANSFER => true,
//                   CURLOPT_ENCODING => "",
//                   CURLOPT_MAXREDIRS => 10,
//                   CURLOPT_TIMEOUT => 0,
//                   CURLOPT_FOLLOWLOCATION => true,
//                   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                   CURLOPT_CUSTOMREQUEST => "POST",
//   CURLOPT_POSTFIELDS => array('user_image'=> new CURLFILE('ayatul_kursi.jpg'),'mobile' => '01681430547'),
//   CURLOPT_HTTPHEADER => array(
//     "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTQ4MDk3MjgsImV4cCI6MTU5NjAxOTMyOCwibmJmIjoxNTk0ODA5NzI4LCJqdGkiOiJXRUpPb1JaRWY0dTAxbjZuIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.Dv_btLqsHqDgVTVCriBfaTiQ5ZcdqhCHVbsebrvQWt8"
//   ),
// ));

//                 $response_surv_profile = curl_exec($curl);

//                 curl_close($curl);

//               $result_response_surv_profile = json_decode($response_surv_profile);
//               dd($result_response_surv_profile);

//                //dd($result_response_surv_profile);

        return redirect("profile");
      }



    public function category_count(Request $request){
      
          //dd($user_type,$mobile,$password);
          // $data = json_encode(array(
          //     "userinfo"  =>  array(   
          //     "participate_mobile" => $request->participate_mobile,
          //  )));

          //   $curl = curl_init();
          //   curl_setopt_array($curl, array(
          //     CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryInfo",
          //     CURLOPT_RETURNTRANSFER => true,
          //     CURLOPT_ENCODING => "",
          //     CURLOPT_MAXREDIRS => 10,
          //     CURLOPT_TIMEOUT => 0,
          //     CURLOPT_FOLLOWLOCATION => true,
          //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          //     CURLOPT_CUSTOMREQUEST => "POST",
          //     CURLOPT_POSTFIELDS =>$data,
          //     CURLOPT_HTTPHEADER => array(
          //       "Content-Type: application/json",
          //       "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
          //       ),
          //     ));

          //   $response = curl_exec($curl);

          //   curl_close($curl);
            
          //   $datas = json_decode($response);

          //   $datas2=$datas->categoryinfo;
         
          //  return view('home',compact('datas2'));
          // dd($datas2);

      }

    public function getCategoryCampaignInfo(Request $request){
      
          // //dd($request);
          // $data = json_encode(array(
          //     "categoryinfo"  =>  array(   
          //     "category_id" => $request->category_id,
          //  )));

          //   $curl = curl_init();

          //     curl_setopt_array($curl, array(
          //       CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getCategoryCampaignInfo",
          //       CURLOPT_RETURNTRANSFER => true,
          //       CURLOPT_ENCODING => "",
          //       CURLOPT_MAXREDIRS => 10,
          //       CURLOPT_TIMEOUT => 0,
          //       CURLOPT_FOLLOWLOCATION => true,
          //       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          //       CURLOPT_CUSTOMREQUEST => "POST",
          //       CURLOPT_POSTFIELDS =>$data,
          //       CURLOPT_HTTPHEADER => array(
          //         "Content-Type: application/json",
          //         "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
          //         ),
          //       ));


          //     $response = curl_exec($curl);

          //     curl_close($curl);
            //dd($response);
            // $data1 = json_decode($response);

            // $data2=$data1->campaign_info;
         
            // return view('frontend.pages.survey',compact('data2'));
           

      }


    public function getCampaignQuestionInfo(Request $request){
      

         $tokenValues = $this->getToken();

         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;


          //dd($request);
          $data = json_encode(array(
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
                CURLOPT_POSTFIELDS =>$data,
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
         
            // return view('frontend.pages.surveyquestion',compact('data_ques'));
           

      }


    public function participateQuestionAnswerStore(Request $request){
               
         $tokenValues = $this->getToken();
         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

                $surveyer_mobile=$request->surveyer_mobile;
                $participate_mobile=$request->participate_mobile;
                $disclose_name=$request->is_disclose;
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

             /*
                foreach($_POST[$x] as $check) {
                      echo $check; 
                   }
              */


        //echo "<br>";
       }
      
     }
 $x++;
     }



          $message = "Completed";
          $data['questionDatas']=$questionDatas;

          $data['message']=$message;
          $data['headerActive']='surveyActive';

//dd($data);
          return redirect('survey/Telecom#SurveyCategoryWrap')->with('success', 'Successfully submited your opinion.');

      }



    public function resubmitQuestionAnswerStore(Request $request){
      
       
         $tokenValues = $this->getToken();
         $token_data = json_decode($tokenValues);
         $token_datas=$token_data->token;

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
      

//dd($request->question_option_2);
        ////  Start submit

          $data = json_encode(
            [
 
              "userinfo"=>[
                "participate_mobile"=>$request->participate_mobile
              ],
              "campaigninfo"=>[
                "disclose_name"=>$request->is_disclose,
                "campaign_id"=>$request->campaign_id,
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

            $curl = curl_init();
//dd($data);
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/participateQuestionAnswerStore",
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
          $response_sendAns = json_decode($response);
}else{
        ////  Start submit

          $data = json_encode(
            [
 
              "userinfo"=>[
                "participate_mobile"=>$request->participate_mobile
              ],
              "campaigninfo"=>[
                "disclose_name"=>$request->is_disclose,
                "campaign_id"=>$request->campaign_id,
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

            $curl = curl_init();
//dd($data);
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/participateQuestionAnswerStore",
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
          $response_sendAns = json_decode($response);
}
          // dd($response_sendAns);

          $participate_mbl=$request->participate_mobile;



        ///// end submit/////////////////////////////////////////////////////////


         $questionDataJson = $request->questionDataJson;
        
         $questionData = json_decode($request->questionDataJson);
         $countArray = $request->countArray;
          $counter = $request->counter;
          if($counter>= $countArray){
            $questionData = '';
            $message = "Completed";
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

    public function VisitorQuestionAnswerStore(Request $request){
      

        $tokenValues = $this->getToken();
        $token_data = json_decode($tokenValues);
        $token_datas=$token_data->token;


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

             // echo $body;
            
 $questionDatas= CurlApiSystem::VisitorQuestionSubmit($q_position, $q_title, $q_option1, $q_option2, $q_option3, $q_option4, $campaign_id, $token_datas);


       }
      
     }
 $x++;
     }




            $message = "Completed";


          $data['message']=$message;
          $data['headerActive']='surveyActive';
          $data['campaign_id']=$campaign_id;

//dd(12);
          return view('frontend.pages.visitorSurvey', $data);


      }

    public function AnonymousQuestionAnswerStore(Request $request){

//****************************************************

        $tokenValues = $this->getToken();
        $token_data = json_decode($tokenValues);
        $token_datas=$token_data->token;

        ////  Start submit

          $data = json_encode(
            [
 
              "userinfo"=>[
                "participate_mobile"=>$request->participate_mobile
              ],
              "campaigninfo"=>[
                "disclose_name"=>$request->campaign_id,
                "campaign_id"=>$request->campaign_id,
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

            $curl = curl_init();
//dd($data);
            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/participateQuestionAnswerStore",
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
          $response_sendAns = json_decode($response);

          // dd($response_sendAns);

          $participate_mbl=$request->participate_mobile;



        ///// end submit/////////////////////////////////////////////////////////


         $questionDataJson = $request->questionDataJson;
        
         $questionData = json_decode($request->questionDataJson);
         $countArray = $request->countArray;
          $counter = $request->counter;
          if($counter>= $countArray){
            $questionData = '';
            $message = "Completed";
            return view('frontend.pages.surveyquestion',compact('questionData','questionDataJson','countArray','counter','message','response_sendAns','participate_mbl'));
          }

         return view('frontend.pages.surveyquestion',compact('questionData','questionDataJson','countArray','counter','response_sendAns','participate_mbl'));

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
