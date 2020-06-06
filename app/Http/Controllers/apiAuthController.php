<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;
use Session;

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
      CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getAccessToken?user_app_key=43423234&imei_no=532334",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "GET",
      CURLOPT_POSTFIELDS =>"{\r\n\t\t\"accessinfo\":{\r\n\t\t\t\"imei_no\":\"\",\r\n\t\t\t\"token\":\"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9zdXJ2ZXlsYW5jZXIuY29tXC9hcGlcL3YxXC9nZXRBY2Nlc3NUb2tlbiIsImlhdCI6MTU2OTM5NDU0OSwiZXhwIjoxNTcwNjA0MTQ5LCJuYmYiOjE1NjkzOTQ1NDksImp0aSI6IlUxdThYR1JQYVRRRmdMc0wiLCJzdWIiOjIsInBydiI6Ijg3ZTBhZjFlZjlmZDE1ODEyZmRlYzk3MTUzYTE0ZTBiMDQ3NTQ2YWEifQ.fwnNqzNWVYXqafXWxn3gxJcb7jPqiuy6liesbZDDgaI\"\r\n\t\t},\r\n\t\t\"campaigninfo\":{\r\n\t\t\"campaign_id\":\"1\"\r\n\t\t}\r\n\t}'",
      CURLOPT_HTTPHEADER => array(
        "Content-Type: text/plain"
        ),
      ));

      $response = curl_exec($curl);

      curl_close($curl);

      return $response;
    }



    private function checkLogin($user_type,$mobile,$password){

        //dd($user_type,$mobile,$password);
        $data = json_encode(array(
            "userinfo"  =>  array(   
            "user_mobile" => $mobile, 
            "password" => $password, 
            "user_role" => $user_type, 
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
            "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
            ),
          ));

        $response = curl_exec($curl);

        curl_close($curl);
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

       $loginValRaw = $this->checkLogin($user_type,$mobile,$password);
       $loginVal = json_decode($loginValRaw);
      
       if(property_exists($loginVal,'success')){
        $user = json_encode(array(
           "user_type"  =>  $user_type,
           "mobile"  =>  $mobile 
           ));
       // dd($user);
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

        return redirect("surveyprofile_form/$mobile");
            // return \Redirect::route('surveyprofile_form/', ['surveyer_mobile'=>$mobile]);
       }
       elseif(property_exists($loginVal,'errors')){
    
        Session::flash('conf_msg','Invalid login');
        return redirect('surveyer_login');
       }
       else{
        return 'Unauthorized';
       }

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

         return redirect('surveyer_login');
    }



    // private function checkSignUp($surveyer_name,$surveyer_mobile,$surveyer_email,$surveyer_age,$surveyer_join_date,$surveyer_district,$surveyer_post_code,$surveyer_address,$surveyer_nid,$surveyer_gender,$surveyer_religion,$surveyer_occupation,$surveyer_zone,$password){

    public function checkSignUp(Request $request){
      
          //dd($user_type,$mobile,$password);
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
            "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
            ),
          ));

          $response = curl_exec($curl);

          curl_close($curl);
          // dd($response);
          $response_signup = json_decode($response);

          if(property_exists($response_signup,'surveyerinfo')){

            
            $signUpData = $response_signup->surveyerinfo; 
                Session::put('hasLogin','Yes');
                Session::put('name',$signUpData->surveyer_name);
                Session::put('user_mobile',$signUpData->surveyer_mobile);
                Session::put('email',$signUpData->surveyer_email);
              return redirect('profile');
          }

          if(property_exists($response_signup,'errors')){
    
              Session::flash('conf_msg','Invalid Sign Up');
              return redirect('surveyer_signUp');
          }


      }


    public function category_count(Request $request){
      
          //dd($user_type,$mobile,$password);
          $data = json_encode(array(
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
              CURLOPT_POSTFIELDS =>$data,
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
                ),
              ));

            $response = curl_exec($curl);

            curl_close($curl);
            
            $datas = json_decode($response);

            $datas2=$datas->categoryinfo;
         
           return view('home',compact('datas2'));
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
                  "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
                  ),
                ));

            $response = curl_exec($curl);

            curl_close($curl);

            //dd($response);
            $data_q = json_decode($response);

            $data_ques=$data_q->all_question;
         
            // return view('frontend.pages.surveyquestion',compact('data_ques'));
           

      }


    public function participateQuestionAnswerStore(Request $request){
      
       //  dd(json_decode($request->questionDataJson));
        
        ////  Start submit







///// end submit


         $questionDataJson = $request->questionDataJson;
        
         $questionData = json_decode($request->questionDataJson);
         $countArray = $request->countArray;
          $counter = $request->counter;
          if($counter>= $countArray){
            $questionData = '';
            $message = "End all questions";
            return view('frontend.pages.surveyquestion',compact('questionData','questionDataJson','countArray','counter','message'));
          }

         return view('frontend.pages.surveyquestion',compact('questionData','questionDataJson','countArray','counter'));

          //dd($user_type,$mobile,$password);
          // $data = json_encode(array(
          //     "userinfo"  =>  array(   
          //     "participate_mobile" => $request->participate_mobile, 
          //  ),
          //     "campaigninfo"  =>  array(   
          //     "campaign_id" => $request->campaign_id, 
          //     "campaign_participate_longitude" => $request->campaign_participate_longitude, 
          //     "campaign_participate_latitude" => $request->campaign_participate_latitude, 
          //  ),
          //     "questionanswerinfo"  =>  array(   
          //     "question_position" => $request->question_position, 
          //     "question_answer_title" => $request->question_answer_title, 
          //     "question_option_1" => $request->question_option_1, 
          //     "question_option_2" => $request->question_option_2, 
          //     "question_option_3" => $request->question_option_3, 
          //     "question_option_4" => $request->question_option_4, 
          //     "question_option_new" => $request->question_option_new, 
          //  )));


          //   $curl = curl_init();
           
          //     curl_setopt_array($curl, array(
          //     CURLOPT_URL => "http://cms.surveylancer.com/api/v2/participateQuestionAnswerStore",
          //     CURLOPT_RETURNTRANSFER => true,
          //     CURLOPT_ENCODING => "",
          //     CURLOPT_MAXREDIRS => 10,
          //     CURLOPT_TIMEOUT => 0,
          //     CURLOPT_FOLLOWLOCATION => true,
          //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          //     CURLOPT_CUSTOMREQUEST => "POST",
          //       CURLOPT_POSTFIELDS =>$data,
          //       CURLOPT_HTTPHEADER => array(
          //         "Content-Type: application/json",
          //         "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
          //         ),
          //       ));

          //   $response = curl_exec($curl);

          //   curl_close($curl);
          // // dd($response);
          // $response_ = json_decode($response);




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
