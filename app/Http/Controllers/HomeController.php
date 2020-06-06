<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
      
        return view('frontend.pages.ParticipateAdd_Assign')->withSurveyId($survey_id);
      //return $survey_id;

    }

    public function ParticipateAddAndAssign(Request $request){
      
          $data = json_encode(
            [
 
              "userinfo"=>[
                "surveyer_mobile"=>$request->surveyer_mobile
              ],
              "campaigninfo"=>[
                "campaign_id"=>$request->campaign_id,
                "participate_mobile"=>$request->participate_mobile
              ],
              "answerinfo"=>[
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
                "campaign_participate_longitude"=>null,
                "campaign_participate_latitude"=>null
              ]
             ]
            );

            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => "http://cms.surveylancer.com/api/v2/surveyerParticipateAddAndAssign",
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

            $respo = curl_exec($curl);

            curl_close($curl);
          // dd($respo);
          $response_addParticipate = json_decode($respo);

          //END-ADD-PARTICIPATION//

////QUESTION PAGE SHOW////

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
            "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
            ),
          ));

        $response_ques = curl_exec($curl);

        curl_close($curl);
        $questionDatas = json_decode($response_ques);

        $questionData=$questionDatas->all_question;
        //dd($questionData);
        $countArray = count($questionData);
        
        $questionDataJson = json_encode($questionData);
        $counter = 0;
        return view('frontend.pages.surveyquestion',compact('response_addParticipate','questionData','countArray','counter','questionDataJson'));

      }

    public function surveyquestion_form($id){

      $survey_id = $id;
      // dd($survey_id);

        $data = json_encode([
            "accessinfo"=>[
              "imei_no"=>"532334",
              "token"=>"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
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
            "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
            ),
          ));

        $response = curl_exec($curl);

        curl_close($curl);
        $questionDatas = json_decode($response);

        $questionData=$questionDatas->all_question;
        // dd($questionData->all_question);
        return view('frontend.pages.surveyquestion',compact('questionData'));

    }



    public function surveyprofile_form($id){

      $surveyer_mbl = $id;
      // dd($survey_id);

            $data = json_encode([
                "accessinfo"=>[
                  "imei_no"=>"532334",
                  "token"=>"eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
                ],
                "userinfo"=>[
                "surveyer_mobile"=>$surveyer_mbl
                ]
              ]);

            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => "http://cms.surveylancer.com/api/v2/getSurveyerInfo",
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
        $questionDatas = json_decode($response);

        $profileData=$questionDatas->surveyerinfo;
         //dd($profileData);
        return view('frontend.pages.profile',compact('profileData'));

    }




    public function home(Request $request)
    {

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
                "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
                ),
              ));

            $response = curl_exec($curl);

            curl_close($curl);
            
            $datas = json_decode($response);

            $datas2=$datas->categoryinfo;


        $data['page_title'] = $this->page_title;
        return view('home', compact('datas2','data'));
    }
    /**
     * Survey Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function survey_index()
    {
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
                  "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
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
                  "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
            $data_Food_ = json_decode($response);
            $data_Food=$data_Food_->campaign_info;
        
           // FOOD Category END



        $data['page_title'] = $this->page_title;
        return view('frontend.pages.survey' , compact('data','data_Telecom','data_Food'));
    }
    /**
     * News Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function news_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.news' , $data);
    }
    /**
     * About Us Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function about_us_index()
    {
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
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.reward' , $data);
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
                  "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9jbXMuc3VydmV5bGFuY2VyLmNvbVwvYXBpXC92MlwvZ2V0QWNjZXNzVG9rZW4iLCJpYXQiOjE1OTAyOTEzMjIsImV4cCI6MTU5MTUwMDkyMiwibmJmIjoxNTkwMjkxMzIyLCJqdGkiOiJqRUdjUmJtSE40QU5oYVZiIiwic3ViIjozLCJwcnYiOiI4N2UwYWYxZWY5ZmQxNTgxMmZkZWM5NzE1M2ExNGUwYjA0NzU0NmFhIn0.MLctvA2wHpm3b-R1UeriP-V87EN8CHPAmbNJu5b7Bks"
                  ),
                ));

            $response = curl_exec($curl);

            curl_close($curl);

            //dd($response);
            $data_q = json_decode($response);

            $data_ques=$data_q->all_question;
         

        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveyquestion' , compact('data_ques','data'));

    }
    /**
     * surveynewsdetails Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveynewsdetails_index()
    {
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
    public function surveyer_signUp_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveyer_signUp' , $data);
    }
}
