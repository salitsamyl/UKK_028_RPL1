<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Foto;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function __construct()
     {
        $this->middleware('auth');
     }

    
     public function index()
    {
        $albums = Album::All();
        return view('album.index',compact('albums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('album.create');
    }

    /** 
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $album = Album :: create([

        'NamaAlbum' => $request->input('NamaAlbum'),
        'Deskripsi' => $request->input('Deskripsi'),
        'UserID'    => $request->input('UserID')
        ]);

        if($album){
            return redirect()->route('album.index')->with('pesan','Data Gambar Berhasil Disimpan!');
        }
 


    }

    /**
     * Display the specified resource.
     */
    public function show(Album $album)
    {
        $album=Album::findOrFail($album->id);
        $foto= Foto::where('AlbumID',$album->id)->get();
        return view('album.show', compact('album','foto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Album $album)
    {
        //
        $albums=Album::findOrFail($album->id);
        return view('album.edit', compact('albums'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Album $album)
    {
        //
        $this->validate($request,['NamaAlbum' => 'required']);

        $album= Album::findOrFail($album->id);
        $album->update([
            'NamaAlbum' => $request->input('NamaAlbum'),
            'Deskripsi' => $request->input('Deskripsi'),
            'UserID'    => $request->input('UserID')
        ]);

        if($album){
            return redirect()->route('album.index')->with('pesan','Data gambar sudah diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Album $album)
    {
        //
        $album=Album::findOrFail($album->id);
        $album->delete();

        if($album){

            return redirect()->route('album.index')->with(['pesan' => 'Data berhasil dihapus']);
        }

    }
}
