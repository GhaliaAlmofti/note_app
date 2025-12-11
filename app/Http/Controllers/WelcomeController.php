<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    // Define a method that returns a simple string
    public function show()
    {
        return "Hello from the WelcomeController! This route is working.";
    }
}