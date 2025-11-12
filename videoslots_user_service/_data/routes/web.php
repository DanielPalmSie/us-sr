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

//Route::get('/', function () {
//    return view('welcome');
//});

//Route::get('/', function ($e, $i) {
//
////    dd($e, $i);
//
//    return response()->json(['success' => false]);
//    //return view('welcome');
//});
Route::get('home', 'Auth\SignUpController@languageDemo');

Route::get('test/session/start', 'Test\TestPhive@setSession');
Route::get('test/session/get', 'Test\TestPhive@getSession');

Route::get('poker/verify', 'PokerController@getVerification');
Route::get('poker/balance', 'PokerController@getBalance');
Route::post('poker/transfer', 'PokerController@doTransfer');

Route::post('games/get', 'GamesController@request');

Route::post('rpc/cms', 'TransferController@rpc');

// echo '<pre>'; var_dump($_SERVER); echo "</pre>"; die;



    //  NEW MOBILE SITE ROUTES
    Route::get('/', 'Vue\VueApp@index'); // this will match routes without lang - KISS applies
    Route::get('{language}/', 'Vue\VueApp@index')
        ->where([ 'language' => '([a-z][a-z])' ]); // en/battle-of-slots 

    /* Battle of Slots Routes*/
    // The environment is either local OR staging...
    Route::get('battle-of-slots/{uri?}', 'Vue\VueApp@index'); // this will match routes without lang 
    Route::get('{language}/battle-of-slots/{uri?}', 'Vue\VueApp@index')
        ->where([ 'language' => '([a-z][a-z])' ]); // en/battle-of-slots 

    Route::fallback('Vue\VueApp@index'); // Default route

// Route::get('newsite/battle-of-slots', 'Vue\VueApp@battleOfSlots');

