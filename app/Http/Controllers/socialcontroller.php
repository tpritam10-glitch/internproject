<?php

namespace App\Http\Controllers;

use App\Models\Social;
use Illuminate\Http\Request;

class socialcontroller extends Controller
{
    public function index(){
        return view('admin.social.create');
    }
    public function inquiry(Request $request){
        $validation = $request->validate([
            'Title'=>'required',
            'Icon'=>'required',
            'Order'=>'required',
            'Status'=>'required'
        ]);
        Social::create($validation);
        return redirect()->back()->with('success','Inquiry submitted succesfully');
    }
}
