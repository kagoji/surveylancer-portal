<?php

namespace App;

use Dotenv\Regex\Result;
use Illuminate\Database\Eloquent\Model;

class CurlApiSystem extends Model
{
    public static function getRequestApi($api, $data, $token){

        if($data != null){
            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => env('BASE_URL').$api,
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

              $response = curl_exec($curl);
              curl_close($curl);
            
            return json_decode($response);
        }else{
            $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => env('BASE_URL').$api,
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

              $response = curl_exec($curl);
              curl_close($curl);
            
            return json_decode($response);
        }
        
    }

    public static function findByNameFromArray($datas, $name){

        $result = 0;
        foreach ($datas as $data){
             if($data->category_name == $name){
                 $result = $data->id;
             }
        }
        return $result;
    }
}
