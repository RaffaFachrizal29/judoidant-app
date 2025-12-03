<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AIcontroller extends Controller
{
    public function index() {
        return view("ai_chat");
    }
}
