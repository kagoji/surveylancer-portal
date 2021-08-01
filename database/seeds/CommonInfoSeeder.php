<?php

use App\MOdel\District;
use App\Model\System;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommonInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try{

            DB::beginTransaction();
            #GetJsonData
            $divisions_data = file_get_contents(base_path('resources/json/bd-divisions.json'));
            $districts_data = file_get_contents(base_path('resources/json/bd-districts.json'));
            $upazilas_data = file_get_contents(base_path('resources/json/bd-upazilas.json'));
            $postcodes_data = file_get_contents(base_path('resources/json/bd-postcodes.json'));


            $now = date('Y-m-d H:i:s');
            $divisions_list = json_decode($divisions_data);
            $districts_list = json_decode($districts_data);
            $upazilas_list = json_decode($upazilas_data);
            $postcodes_list = json_decode($postcodes_data);

            if(isset($divisions_list->divisions) && count($divisions_list->divisions)>0) {


                #DistrictLADD
                foreach ($divisions_list->divisions as $divisions) {

                    $divisions_add = new \App\Model\Division();
                    $divisions_add->division_name = $divisions->name;
                    $divisions_add->division_bn_name = $divisions->bn_name;
                    $divisions_add->division_lat = $divisions->lat;
                    $divisions_add->division_long = $divisions->long;
                    $divisions_add->save();
                }

                echo "\e[32mSeeding:\e[0m Divisions list Added\r\n";

            }else throw new Exception('Divisons list missing');

            if(isset($districts_list->districts) && count($districts_list->districts)>0) {


                #DistrictLADD
                foreach ($districts_list->districts as $districts) {

                    $district_add = new \App\Model\District();
                    $district_add->division_id = (int)$districts->division_id;
                    $district_add->district_name = $districts->name;
                    $district_add->district_bn_name = $districts->bn_name;
                    $district_add->district_lat = $districts->lat;
                    $district_add->district_long = $districts->long;
                    $district_add->save();
                }

                echo "\e[32mSeeding:\e[0m Districts list Added\r\n";

            }else throw new Exception('Districts list missing');

            if(isset($upazilas_list->upazilas) && count($upazilas_list->upazilas)>0) {

                #UpazilasADD
                foreach ($upazilas_list->upazilas as $upazilas) {
                    $upazilas_add = new \App\Model\Upazila();
                    $upazilas_add->district_id = (int) $upazilas->district_id;
                    $upazilas_add->upazila_name = $upazilas->name;
                    $upazilas_add->upazila_bn_name = $upazilas->bn_name;
                    $upazilas_add->save();
                }

                echo "\e[32mSeeding:\e[0m Upazila List Added\r\n";

            }else throw new Exception('Upazila list missing');


            if(isset($postcodes_list->postcodes) && count($postcodes_list->postcodes)>0) {

                #PostcodeADD
                foreach ($postcodes_list->postcodes as $postcodes) {
                    $postcodes_add = new \App\Model\Postcode();
                    $postcodes_add->division_id = $postcodes->division_id;
                    if(isset($postcodes->district_id))
                        $postcodes_add->district_id = $postcodes->district_id;
                    else{
                        $district_id = District::where('district_name','LIKE',$postcodes->district)->first();
                        $postcodes_add->district_id = $district_id->id;
                    }
                    $postcodes_add->upazila = $postcodes->upazila;
                    $postcodes_add->postOffice = $postcodes->postOffice;
                    $postcodes_add->postCode = $postcodes->postCode;

                   $postcodes_add->save();
                }

                echo "\e[32mSeeding:\e[0m Postcodes List Added\r\n";

            }else throw new Exception('Postcodes list missing');

            DB::commit();
            echo "\e[32mSeeding:\e[0m CommonInfo Added successfully.\r\n";

        }catch (\Exception $e) {

            DB::rollback();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            echo "\e[32mSeeding:\e[0m ".$e->getMessage()."\r\n";

        }


    }
}
