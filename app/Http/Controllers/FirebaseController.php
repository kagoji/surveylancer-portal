<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Home;
use Exception;
use Cookie;
use Session;

class FirebaseController extends Controller
{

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

            $_SESSION['verified_mobile']=$mobile;
            return redirect()->to('/surveyer_signUp/')->with('message',"OTP verification successfully completed.");

        }else{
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
            // $_SESSION['verified_mobile']=$mobile;

            return redirect()->to('/forgotpassword/'.$mobile)->with('message',"OTP verification successfully completed.");

        }else{
            return redirect()->to('/otp/verifications')->with('errormessage',"Mobile number is not verified");
        }

    }





}
