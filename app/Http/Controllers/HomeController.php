<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Apply middleware
     */
    public function __construct()
    {
        // Only require auth for all methods EXCEPT studentform
        $this->middleware('auth')->except(['studentform']);
    }

    /**
     * Show home page (you can update the view)
     */
    public function index()
    {
        return view('home'); // update if needed
    }

    /**
     * Handle file upload
     */
    public function fileUpload(Request $request)
    {
        $file = $request->file('my_file');
        $file->store("/images/", "public");
        return $request->all();
    }

    /**
     * Show student form
     */
    public function studentForm()
{
    return view('student.form'); // matches form.blade.php
}

}