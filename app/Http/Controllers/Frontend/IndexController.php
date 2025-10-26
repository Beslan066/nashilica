<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        return view('frontend.index');
    }

    public function posts()
    {
        return view('frontend.posts.index');
    }

    public function single() {
        return view('frontend.single');
    }

    public function archive() {
        return view('frontend.archive');
    }

    public function about() {
        return view('frontend.about');
    }

    public function contact() {
        return view('frontend.contact');
    }
}
