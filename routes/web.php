<?php

use Illuminate\Support\Facades\Route;
use App\Entry;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('blog', 'BlogController@index');
Route::get('blog/create', 'BlogController@create');
Route::post('blog/store', 'BlogController@store');

Route::get('/test', function () {
    $str = 'welcome<br>welcome';
    echo $str;
});

Route::get('/dump', function () {
    $entry = new Entry;
    var_dump($entry);
});

Route::get('/insert', function () {
    $entry = new Entry;
    $entry->title = 'test01';
    $entry->body = "test01 body¥n this is a body text.";
    $entry->save();
    $id = $entry->id;
    var_dump($id);
});

