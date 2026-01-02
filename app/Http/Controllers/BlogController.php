<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Blogs;

class BlogController extends Controller
{
    //
    public function index() {
        echo 'データ一覧画面';
    }
    //
    public function create() {
        echo 'データ追加画面';
        return view('blog.create');
    }
    //
    public function store(Request $request) {
        //echo 'データ一覧画面';
        //var_dump($request);
        $title = $request->title;
        $body = $request->body;
        return redirect('blog/create')->withInput();
    }
}
