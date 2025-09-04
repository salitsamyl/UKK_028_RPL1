<?php

namespace App\Http\Controllers;
use App\Models\LikeFoto;
use App\Models\Foto;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeFotoController extends Controller
{
   
    public function __construct(){
        $this->middleware('auth');
    }
   
   
   
     public function index()
    {
        $fotos = Foto::All();
        return view('home', compact('fotos'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $like = LikeFoto::create([
            'UserID'       => Auth::user()->id,
            'FotoID'       => $request->input('FotoID'),
             ]);
             
             if($like){
                return redirect()->route('home')->with('pesan','Terima kasih sudah menyukai foto ini!');
             }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
