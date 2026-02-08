<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $x=$request->input('x');

        if($x) {
            return view('search.index',['users'=>collect(),'x'=>$x]);
        }

        $users= User::where('name','like',"%{$x}")
        ->get();

        return view('search.index',['users'=>$users,'x'=>'$x']);
    }
}
