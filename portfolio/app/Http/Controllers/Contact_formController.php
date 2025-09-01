<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Contact_formController extends Controller
{
    public function index(){
        return view('Contact_form');
    }
    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'message'=>'required'
        ]);

        // Store the validated data in the database or send an email
        // For demonstration, we'll just return a success message

        return back()->with('success', 'Your message has been sent successfully!');
    }
}