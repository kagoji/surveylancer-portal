<?php

namespace App\Model;
use Session;

use Dotenv\Regex\Result;
use Illuminate\Database\Eloquent\Model;

class CurlApiSystem extends Model
{

    public static function getRequestApi($api, $data, $token){

      try {
          
          if($data != null){

              $curl = curl_init();
                curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://cms.surveylancer.com/api/v2/'.$api,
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
                "Authorization: Bearer ".$token
                  ),
                ));
              
              $pre_response = curl_exec($curl);

                if(curl_errno($curl)){
                  return false;
                }
                curl_close($curl);
              
                $response=json_decode($pre_response,true);

                if(isset($response['errors'])){  
                    Session::put('token_datas',null);
                    return false;
                }
              return json_decode($pre_response);

          }else{
              
              $curl = curl_init();
                curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://cms.surveylancer.com/api/v2/'.$api,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                "Authorization: Bearer ".$token
                  ),
                ));

              $pre_response = curl_exec($curl);
                if(curl_errno($curl)){
                  return false;
                }
              curl_close($curl);
            
              $response=json_decode($pre_response,true);

              if(isset($response['errors'])){  
                  Session::put('token_datas',null);
                  return false;
              }
            return json_decode($pre_response);

          }

      }

      //catch exception
      catch(Exception $e) {
        
        return view('frontend.pages.404');

      }
        
    }


    public static function getRequestApi_with_false($api, $data, $token){

      try {
          
          if($data != null){

              $curl = curl_init();
                curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://cms.surveylancer.com/api/v2/'.$api,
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
                "Authorization: Bearer ".$token
                  ),
                ));
              
              $pre_response = curl_exec($curl);

                // if(curl_errno($curl)){
                //   return false;
                // }
                curl_close($curl);
              
                $response=json_decode($pre_response,true);

                // if(isset($response['errors'])){  
                //     Session::put('token_datas',null);
                //     return false;
                // }
              return json_decode($pre_response);

          }else{
              
              $curl = curl_init();
                curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://cms.surveylancer.com/api/v2/'.$api,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                "Authorization: Bearer ".$token
                  ),
                ));

              $pre_response = curl_exec($curl);
                // if(curl_errno($curl)){
                //   return false;
                // }
              curl_close($curl);
            
              $response=json_decode($pre_response,true);

              // if(isset($response['errors'])){  
              //     Session::put('token_datas',null);
              //     return false;
              // }
            return json_decode($pre_response);

          }

      }

      //catch exception
      catch(Exception $e) {
        
        return view('frontend.pages.404');

      }
        
    }

    public static function findByNameFromArray($datas, $name){

            $result = 0;
            if($datas){
              foreach ($datas as $data){
                  if($data->category_name == $name){
                        $result = $data->id;
                  }
              }
            }else{
              $result=1;
            }
            return $result;
              
    }

    public static function QuestionSubmit($q_position,$q_title,$q_option1,$q_option2,$q_option3,$q_option4,$participate_mobile,$disclose_name,$campaign_id,$token,$surveyer_mobile){

      
      try{

          if ($q_option1=='NULL') { $q_option1=null; }
          if ($q_option2=='NULL') { $q_option2=null; }
          if ($q_option3=='NULL') { $q_option3=null; }
          if ($q_option4=='NULL') { $q_option4=null; }

        if ($surveyer_mobile==$participate_mobile) {

          $data_multi = json_encode(
            [
              "userinfo"=>[
                "participate_mobile"=>$participate_mobile,
              ],
              "campaigninfo"=>[
                "disclose_name"=>$disclose_name,
                "campaign_id"=>$campaign_id,
                "permission_for_analysis"=>1,
                // "campaign_participate_longitude"=>34432432,
                // "campaign_participate_latitude"=>34432432
              ],
              "questionanswerinfo"=>[
                "question_position"=>$q_position,
                "question_answer_title"=>$q_title,
                "question_option_1"=>$q_option1,
                "question_option_2"=>$q_option2,
                "question_option_3"=>$q_option3,
                "question_option_4"=>$q_option4,

                "question_option_new"=>null
              ]
             ]
            );

          $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "https://cms.surveylancer.com/api/v2/participateQuestionAnswerStore",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_multi,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                "Authorization: Bearer ".$token
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
             $submit=json_decode($response);
             return $submit;

        }else{

          $data_multi = json_encode(
            [
              "userinfo"=>[
                "surveyer_mobile"=>$surveyer_mobile,
              ],
              "campaigninfo"=>[
                // "disclose_name"=>$disclose_name,
                "participate_mobile"=>$participate_mobile,
                // "campaign_participate_longitude"=>34432432,
                // "campaign_participate_latitude"=>34432432
              ],
              "answerinfo"=>[
                "answer_campaign_id"=>$campaign_id,
                "answer_question_position"=>$q_position,
                "question_answer_title"=>$q_title,
                "question_option_1"=>$q_option1,
                "question_option_2"=>$q_option2,
                "question_option_3"=>$q_option3,
                "question_option_4"=>$q_option4,

                "question_option_new"=>null
              ]
             ]
            );

          $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => "https://cms.surveylancer.com/api/v2/QuestionAnswerStore",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS =>$data_multi,
                CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/json",
                "Authorization: Bearer ".$token
                  ),
                ));

              $response = curl_exec($curl);
              curl_close($curl);
            
             $submit=json_decode($response);
             return $submit;
        }

      }catch(Exception $e){

          return view('frontend.pages.404');
      }


    }


    public static function VisitorQuestionSubmit($q_position,$q_title,$q_option1,$q_option2,$q_option3,$q_option4,$campaign_id, $token_datas){

      try{

        $campaign_id=base64_decode($campaign_id);
        $campaign_id= (explode("_",$campaign_id)[1]);

          $questionArray = (session::get('question_array'))? session::get('question_array') : [];

          if ($q_option1=='NULL') { $q_option1=null; }
          if ($q_option2=='NULL') { $q_option2=null; }
          if ($q_option3=='NULL') { $q_option3=null; }
          if ($q_option4=='NULL') { $q_option4=null; }


            $newData = [
                "question_position"=>$q_position,
                "question_answer_title"=>$q_title,
                "question_option_1"=>$q_option1,
                "question_option_2"=>$q_option2,
                "question_option_3"=>$q_option3,
                "question_option_4"=>$q_option4,


                "question_option_new"=>null,
                "campaign_id"=>$campaign_id,
            ];

         array_push( $questionArray, $newData );
         session::put('question_array', $questionArray );

      }catch(Exception $e){

            return view('frontend.pages.404');
        }

    }
}
