<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
   
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

     
    public function index()
    {
    
        $fotos = Foto::All();
        return view('home', compact('fotos'));
    }

    public function fotohome($id){

        $albums=Album::findOrFail($id);
        $fotos=Foto::where('ALbumID',$id)->get();
        return view('fotohome',compact('fotos','albums'));
    }
}
