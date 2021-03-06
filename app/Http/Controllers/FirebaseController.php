<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Home;
use Exception;
use Cookie;
use Session;

use Auth;



class FirebaseController extends Controller
{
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
          curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

          $token_data = json_decode($response);
          $token_datas=$token_data->token;

          Session::put('token_datas',$token_datas);

      return $token_datas;
    }


    public function __construct()
    {
        $this->page_title = \Request::route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ?  $description['desc']:$this->page_title;
    }


    /********************************************
    ## OTPVerification
     *********************************************/
    public function OTPVerification()
    {
        $cookie_name = 'user_msisdn';
        /*if(\Cookie::has($cookie_name)){
            $msisdn = \Cookie::get($cookie_name);
            return redirect()->to('/');
        }else{*/

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;

            return \View::make('firebase.otp-verify',$data);
        // }

    }


    /********************************************
    ## FinalRedirectPage
     *********************************************/
    public function FinalRedirectPage($mobile)
    {
        $now=date('Y-m-d H:i:s');


        if(isset($mobile)&& !empty($mobile)){
            /*$msisdn= $mobile;
            $formatted_msisdn = "880".substr($msisdn, -10);

            $cookie_name = 'user_msisdn';
            \Cookie::queue('user_msisdn', $formatted_msisdn, 4320);
            \Cookie::queue('get_mobile_number',$formatted_msisdn,4320);
            return redirect()->to('/otp/verification')->with('message',"OTP verification successfully completed.");*/



#Start: Participate signUp

            $mobile=str_replace("+88","","$mobile");
            $token_datas = $this->getToken();

            $data_participate_registration = json_encode(array(
              "userinfo"  =>  array(   
              "participate_name" => null, 
              "participate_mobile" => $mobile, 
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

              $curl = curl_init();

              curl_setopt_array($curl, array(
              CURLOPT_URL => "https://cms.surveylancer.com/api/v2/participateRegistration",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false),
              CURLOPT_POSTFIELDS =>$data_participate_registration,
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer ".$token_datas
                ),
              ));

              $response_participate_registration = curl_exec($curl);

              curl_close($curl);
 
              $response_participate_signup = json_decode($response_participate_registration);
            //dd($response_participate_signup);



              
                // Session::put('hasLogin','Yes');
                // Session::put('user_role','participate');
                // Session::put('user_mobile',$mobile);



              if(isset($response_participate_signup->success)) {

                  $successmessage = isset($response_participate_signup->success->successMessage)? $response_participate_signup->success->successMessage : 'OTP verification successfully completed.';

                    Session::put('hasLogin','Yes');
                    Session::put('id',$response_participate_signup->participateinfo->id);
                    Session::put('name',$response_participate_signup->participateinfo->participate_name);
                    Session::put('user_role','participate');
                    Session::put('user_mobile',$response_participate_signup->participateinfo->participate_mobile);

                    $mobile=base64_encode($mobile);
                    return redirect()->to('/surveyer_signUp/'.$mobile)->with('message',"OTP verification successfully completed.");


                }elseif(isset($response_participate_signup->errors)) {
        
                  $errormessage = isset($response_participate_signup->errors->errorMessage)? $response_participate_signup->errors->errorMessage : 'Invalid Sign Up';
                  return redirect()->to('/surveyer_login')->with('errormessage', $errormessage);
                  
                }

#End: Participate signUp

            $mobile=base64_encode($mobile);
            return redirect()->to('/surveyer_signUp/'.$mobile)->with('message',"OTP verification successfully completed.");

        } else{
            return redirect()->to('/otp/verification')->with('errormessage',"Mobile number is not verified");
        }

    }


    ## FORGOT PASS WORD
     ##*********************************************/
    public function OTPVerification_pass()
    {
        $cookie_name = 'user_msisdn';
        /*if(\Cookie::has($cookie_name)){
            $msisdn = \Cookie::get($cookie_name);
            return redirect()->to('/');
        }else{*/

            $data['page_title'] = $this->page_title;
            $data['page_desc'] = $this->page_desc;

            return \View::make('firebase.forgot_pass_otp',$data);
        // }

    }


    /********************************************
    ## FinalRedirectPage
     *********************************************/
    public function FinalRedirectPage_pass($mobile)
    {
        $now=date('Y-m-d H:i:s');


        if(isset($mobile)&& !empty($mobile)){
            /*$msisdn= $mobile;
            $formatted_msisdn = "880".substr($msisdn, -10);

            $cookie_name = 'user_msisdn';
            \Cookie::queue('user_msisdn', $formatted_msisdn, 4320);
            \Cookie::queue('get_mobile_number',$formatted_msisdn,4320);
            return redirect()->to('/otp/verification')->with('message',"OTP verification successfully completed.");*/


              $mobile=base64_encode($mobile);

            return redirect()->to('/forgotpassword/'.$mobile)->with('message',"OTP verification successfully completed.");

        }else{
            return redirect()->to('/otp/verifications')->with('errormessage',"Mobile number is not verified");
        }

    }





}
