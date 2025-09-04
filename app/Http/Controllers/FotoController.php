<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Album;
use App\Models\Foto;

class FotoController extends Controller
{

    public function __construct()
    {
       $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $UserID= Auth::user()->id;
        $fotos= Foto::where('UserID', $UserID)->get();
        return view('foto.index', compact('fotos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $albums = Album::all();
        return view('foto.create',compact('albums'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $namafoto = time().'.'.$request->LokasiFile->extension();

        $request->LokasiFile->move(public_path('img'), $namafoto);

        $fotos = Foto::create([
            'JudulFoto'       => $request->input('JudulFoto'),
            'LokasiFile'      => $namafoto,
            'DeskripsiFoto'   => $request->input('DeskripsiFoto'),
            'AlbumID'         => $request->input('AlbumID'),
            'UserID'          => $request->input('UserID')
        ]);

        return redirect()->route('foto.index')->with('pesan','Data Gambar created succesfully');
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
    public function edit(Album $album)
    {
        return view('album.edit', compact('albums'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Album $album)
    {
        $this->validate($request, [
            'NamaAlbum' => 'required'
        ]);

        $album=ALbum::findOrFail($album->id);
        $album->update([
            'NamaAlbum' => $request->input('NamaAlbum'),
            'Deskripsi' => $request->input('Deskripsi'),
            'UserID'    => $request->input('UserID'),
        ]);

        if($album){
            return redirect()->route('album.index')->with('pesan','Gambar sudah diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Foto $foto)
    {
        $image_path= public_path('images/'.$foto->LokasiFile);
        if(file_exists($image_path)){
            unlink($image_path);
        }

        $foto->delete();

        return redirect()->route('foto.index')->with('pesan', 'image deleted succesfully');

    }
}
