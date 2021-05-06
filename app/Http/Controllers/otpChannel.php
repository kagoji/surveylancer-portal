<?php

namespace App\Http\Controllers;

use App\CurlApiSystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;


class otpChannel extends Controller
{
    //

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

              curl_close($curl);

            $token_data = json_decode($response);
            $token_datas=$token_data->token;

            Session::put('token_datas',$token_datas);

            return $token_datas;

        }catch(Exception $e){

            return "false";
        }
    }


    public function ForgetPasswordOTP(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          return redirect('/404'); }

        // $data['page_title'] = $this->page_title;
          $data['user_mobile'] =null;
//dd(11);
        return view('frontend.pages.forgetPass' , $data);
    }


    public function ForgetPasswordOTP_send(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          return redirect('/404'); }

        $number_length=substr($request->user_mobile, -11);

                  //Check Users
            $check_info = json_encode(array(
              "userinfo"  =>  array(
              "surveyer_mobile" => $number_length,
            )));

            $user_infos= CurlApiSystem::getRequestApi_with_false('getSurveyerInfo', $check_info, $token_datas);
            //dd($user_infos);
            if(!$user_infos){
                return redirect('surveyer_login')->with('errormessage', "You are not a registered user. Please sign up.");
            }


        
        $prefix=substr($number_length, 0, -9);
        
        if ($prefix!=01) {
            $data['user_mobile']=null;
            $data['errormessage']='Invalid number. Please provide 11 digit mobile number.';
            return view('frontend.pages.forgetPass',$data);
        }


          $otp_data = json_encode(array(
              "accessinfo"  =>  array(
              "token" => $token_datas,
            ),
              "userinfo"  =>  array(
              "user_mobile" => $number_length,
            )));

            
          $result_otp= CurlApiSystem::getRequestApi('otpSend', $otp_data, $token_datas);
              if(!$result_otp){
                  $data['user_mobile']=null;
                  $data['errormessage']='Invalid number. Please provide 11 digit mobile number.';
                  return view('frontend.pages.otp' , $data);
              }

          //$data['user_mobile'] = $request->user_mobile;

          Session::put('otp_send_mobile',$request->user_mobile);
          return redirect()->route('ForgetPasswordOTP_send_view');
          

        // $data['page_title'] = $this->page_title;

        //return view('frontend.pages.forgetPass' , $data);
    }

    public function ForgetPasswordOTP_send_view(Request $request)
    {
      $otp_send_mobile=Session::get('otp_send_mobile');
      //dd($otp_send_mobile);
      $data['user_mobile'] = $otp_send_mobile;
    
      return view('frontend.pages.forgetPass' , $data);
    }


    public function ForgetPasswordOTP_verefy(Request $request)
    {

        $token_datas = '';

          if (Session::get('token_datas') == null) {
              $token_datas = $this->getToken();
          } else {
              $token_datas = Session::get('token_datas');
          }

          if ($token_datas == null || $token_datas == 'false'){
          return redirect('/404'); }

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
            //$data['page_title'] = $this->page_title;
            $data['errormessage']='wrong otp';
            return view('frontend.pages.forgetPass' , $data);

          }

          if(property_exists($verefy_otp,'success')){
              
              $data['user_mobile']=$request->user_mobile;
              return view('frontend.pages.forgotpassword' , $data);

          }else{

                $data['user_mobile'] = $request->user_mobile;
                // $data['page_title'] = $this->page_title;

                return view('frontend.pages.forgetPass' , $data);
          }

      }catch(Exception $e){

            return view('frontend.pages.404');
        }
          
    }

}
