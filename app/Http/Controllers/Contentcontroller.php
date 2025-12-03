<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Contentcontroller extends Controller
{
    public function content()
    {
        return view('content'); 
    }

    public function article()
    {
        return view('artikel.artikel1'); 
    }
    public function article2()
    {
        return view('artikel.artikel2'); 
    }

    public function article3()
    {
        return view('artikel.artikel3'); 
    }

    public function article4()
    {
        return view('artikel.artikel4'); 
    }

    public function article5()
    {
        return view('artikel.artikel5'); 
    }
    public function article6()
    {
        return view('artikel.artikel6'); 
    }
   public function article7()
    {
        return view('artikel.artikel7'); 
    }
    public function article8()
    {
        return view('artikel.artikel8'); 
    }

    public function about()
    {
        return view('about'); 
    }
    
    public function home()
    {
        return view('home'); 
    }
}
