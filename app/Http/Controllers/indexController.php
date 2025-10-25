<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RequestModel;

class indexController extends Controller
{
   public function service(){
    return view('service');
   }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'message' => 'required|string',
        ]);

      RequestModel::create($request->except('_token'));


        return back()->with('success', 'Your request has been sent successfully!');
    }
}
