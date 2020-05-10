<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/',array('as'=>'home' , 'uses' =>'HomeController@home'));
//Route::get('/','HomeController@home')->name('home');
Route::get('survey','HomeController@survey_index')->name('survey');
Route::get('news','HomeController@news_index')->name('news');
Route::get('about_us','HomeController@about_us_index')->name('about_us');

?>