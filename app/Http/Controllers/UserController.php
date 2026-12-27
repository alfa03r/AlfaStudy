<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{
    public function index()
    {
        return view('pages.biodata');
    }

    public function store(Request $request)
    {
        $name = $request['name'];
        $bio = $request['bio'];

        return view('pages.home', ['name' => $name, 'bio' => $bio]);
    }
}
