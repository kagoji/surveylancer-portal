<?php
/**
 * Created by PhpStorm.
 * User: anupa
 * Date: 1/9/2024
 * Time: 12:24 PM
 */

    function shout($string)
    {
        $eng_int = [1,2,3,4,5,6,7,8,9];
        return strtoupper($string);
    }

function en2bnNumber ($number){
    $search_array= array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
    $replace_array= array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
    $bn_number = str_replace($search_array, $replace_array, $number);
    return $bn_number;
}

