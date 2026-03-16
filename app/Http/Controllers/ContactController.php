<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        Contact::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'contact'=>$request->contact
        ]);

        return back()->with('success','Data Stored Successfully');
    }
}
