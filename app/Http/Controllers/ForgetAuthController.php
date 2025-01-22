<?php

namespace App\Http\Controllers;

use App\Model\OTP;
use App\Model\System;
use App\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Session;

class ForgetAuthController extends Controller
{
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     * Forget OTP Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function forgetOtpPage(Request $request) 
    {
        // return 'xvcvc';
        // \Session::has('user_forget_otp_mobile')
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $user_mobile = $request->session()->get('user_forget_otp_mobile');
        $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)
            ->where('expired_time', '>=', $now)
            ->orderBy('id', 'desc')
            ->first();


            if (isset($client_otp_info) && !empty($client_otp_info)) {
            $sendTime = Carbon::createFromFormat('Y-m-d H:i:s', $now);
            $expiredTime = Carbon::createFromFormat('Y-m-d H:i:s', $client_otp_info->expired_time);

            // Get the total difference in seconds
            $totalSeconds = $sendTime->diffInSeconds($expiredTime);

            // Calculate the minutes and seconds
            $minutes = floor($totalSeconds / 60);
            $seconds = $totalSeconds % 60;

            // Format the result as "minute:second"
            $timeDifference = sprintf('%02d:%02d', $minutes, $seconds);

            // return "Exact time difference: $timeDifference";
            
                $otp = $timeDifference;
            }else{
                $otp = '00:01';
            }

            
            if($otp == '00:01'){
                Session::forget('user_forget_otp_mobile');
            }
            
        if (\Auth::check())
            return redirect('/profile')->with('errormessage', 'Something wrong happened!');

        $data['page_title'] = $this->page_title;  

        return view('frontend.pages.forget-otp', $data);
    }

    /**
     * OTPPage
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function forgetOtpSendRequest(Request $request)
    {
        try {

            if (\Auth::check())
                return redirect('/profile')->with('errormessage', 'Something wrong happened!');

            $user_mobile = substr($request->user_mobile, -11);
            $current_user_info = \DB::table('users')->where('user_mobile', $user_mobile)->first();

            $operator = System::MobileNumberVerifyed($request->user_mobile);

            if (!is_numeric($user_mobile) || strlen($user_mobile) != 11 || $operator=='NO_MSISDN')
                return redirect('/survey-forget-otp')->with('errormessage', 'Please enter 11 Digit Mobile Number.');

            if (!isset($current_user_info->id))
                return redirect('/survey-forget-otp')->with('errormessage', 'No account found of this mobile number: '.$user_mobile.'. Please Sign up');

            if ($current_user_info->user_role =='client')
                return redirect('/survey-forget-otp')->with('errormessage', 'Please visit Client portal for Sign In');


            if (!is_numeric($user_mobile) || strlen($user_mobile) != 11)
                return redirect('/survey-forget-otp')->with('errormessage', 'Please enter 11 Digit Mobile Number.');


            #OTP Send Request
            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');
            $expired_time = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +3 minutes"));
            $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)->where('send_date', $today)->count();
            //dd($client_otp_info);
            if ($client_otp_info < 5) {

                $client_otp = mt_rand(1000, 9999);
                $message = 'Surveylancer verification code is ' . $client_otp;

                $otp_send = OTP::SendSMS($user_mobile, $message);

                $verify_status =  0;
                $client_otp_data_info = array(
                    'msisdn' => $user_mobile,
                    'operator' => '',
                    'otp_for' => 'forget-password',
                    'secret_key' => $client_otp,
                    'send_date' => date('Y-m-d'),
                    'send_time' => $now,
                    'expired_time' => $expired_time,
                    'verify_status' => $verify_status,
                    'otp_status' => '1',
                    'created_at' => $now,
                    'updated_at' => $now,
                );


                $client_otp_send = \DB::table('otp_tbl')->insert($client_otp_data_info);

                System::CustomLogWritter('smslog', 'otp_send_log', json_encode($client_otp_data_info));

                \Session::put('user_forget_otp_mobile', $user_mobile);

                return redirect('/survey-forget-otp')->with('success', "Now submit confirmation code to verify your mobile number:" . $user_mobile);

            } else {
                return redirect('/survey-forget-otp')->with('errormessage', "Today limit is over, try tomorrow.");
            }


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }

    /**
     * OTP Verify Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function forgetOtpVerifyRequest(Request $request)
    {
        try {

            if (\Auth::check())
                return redirect('/profile')->with('errormessage', 'Something wrong happened!');


            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');

            $user_mobile = substr($request->user_mobile, -11);
            $otp = $request->otp;

            if (!empty($otp) && is_numeric($user_mobile) && strlen($user_mobile) == 11) {

                $client_otp_info = OTP::where('msisdn', $user_mobile)
                    ->where('expired_time', '>=', $now)
                    ->where('verify_status', 0)
                    ->orderBy('id', 'desc')
                    ->first();

                if (isset($client_otp_info) && !empty($client_otp_info) && ($client_otp_info->secret_key == $otp)) {

                    $client_otp_info->verify_status=1;
                    $client_otp_info->save();
                    \Session::forget('user_forget_otp_mobile');
                    \Session::put('user_forget_change_password_mobile',$user_mobile);

                    return redirect('/survey-forget-change-password')->with('success', 'Mobile number is verified. Please Change your password.');

                } else return redirect('/survey-forget-otp')->with('errormessage', "Invalid Mobile OTP");

            } else return redirect('/survey-forget-otp')->with('errormessage', "Invalid Mobile No");


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }


    /**
     * otp time calculate
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function OtpTimeCount(Request $request){
        // return $request->mobile;
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $user_mobile = $request->mobile;


        $client_otp_info = \DB::table('otp_tbl')->where('msisdn', $user_mobile)
            ->where('expired_time', '>=', $now)
            ->orderBy('id', 'desc')
            ->first();


            if (isset($client_otp_info) && !empty($client_otp_info)) {
            $sendTime = Carbon::createFromFormat('Y-m-d H:i:s', $now);
            $expiredTime = Carbon::createFromFormat('Y-m-d H:i:s', $client_otp_info->expired_time);

            // Get the total difference in seconds
            $totalSeconds = $sendTime->diffInSeconds($expiredTime);

            // Calculate the minutes and seconds
            $minutes = floor($totalSeconds / 60);
            $seconds = $totalSeconds % 60;

            // Format the result as "minute:second"
            $timeDifference = sprintf('%02d:%02d', $minutes, $seconds);

            // return "Exact time difference: $timeDifference";
            
                $otp = $timeDifference;
            }else{
                $otp = '00:01';
            }
            return $otp;
    }

    /**
     * Forget Change Password Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function forgetChangePasswordPage()
    {
        if (\Auth::check())
            return redirect('/profile')->with('errormessage', 'Something wrong happened!');

        if(!\Session::has('user_forget_change_password_mobile')){
            System::ErrorLogWrite('Session Mobile Number Missing in Forget Password Change Page');
            return redirect('/survey-forget-otp')->with('errormessage', 'Something wrong happened!.');
        }

        $data['page_title'] = $this->page_title;
        return view('frontend.pages.forget-change-password', $data);
    }

    /**
     * Forget Change Password Submit
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function forgetChangePasswordSubmit(Request $request)
    {
        try {

            $validator = \Validator::make($request->all(), [
                'password' => 'required|min:6',
                'user_mobile' => 'required|numeric|digits:11',
                'confirm_password' => 'required|same:password',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');
            $user_mobile = substr($request->user_mobile, -11);

            $user_info= User::where('user_mobile',$user_mobile)->first();

            if(!isset($user_info->id))
                throw new \Exception('Invalid User');

            $update_data['password']=bcrypt($request->password);
            $update_data['plain_password']=$request->password;
            $update_data['updated_at']=$now;
            $password_update_info= User::where('user_mobile',$user_mobile)->update($update_data);

            \Session::forget('user_forget_change_password_mobile');
            return redirect('/survey-login')->with('success', 'Password has been changed. Please login to continue.');


        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $e->getMessage());
        }
    }

}
