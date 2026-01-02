<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Blogs;

class BlogContorller extends Controller
{
    //
    public function index() {
        echo 'データ一覧画面';
    }
    //
    public function create() {
        echo 'データ追加画面';
    }
    //
    public function store() {
        //echo 'データ一覧画面';
    }
}
