@extends('layouts.app')

@section('content')
<div class="container">
   <div class="row justify-content-center">
    <div class="row-md-8">
        <a href="{{route('foto.index')}}" class="btn btn-dark my-2 btn-sm">Lihat Foto Saya</a>
        <a href="{{route('album.index')}}" class="btn btn-dark my-2 btn-sm">Lihat Album Saya</a>
        <div class="card border"   style=" .card.border  border: 1px solid black;">
            <div class="card-header text-center bg-dark"><h4 class="text-light">Upload Foto</h4></div>

            <div class="card-body" style="border: 1px solid black;">
                <form method="POST" action="{{ route('foto.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3">
                    <label for="alamat" class="col-md-4 col-form-label text-md-end" >Judul Foto</label>
                    <div class="col-md-6">
                        <input id="alamat" style="border: 1px solid black;" type="text" class="form-control" name="JudulFoto" required autocomplete="new-password">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="alamat" class="col-md-4 col-form-label text-md-end">Description</label>
                    <div class="col-md-6">
                        <input id="alamat" type="text" style="border: 1px solid black;" class="form-control" name="DeskripsiFoto" required autocomplete="new-password">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="alamat" class="col-md-4 col-form-label text-md-end">Lokasi File</label>
                    <div class="col-md-6">
                        <input id="alamat" type="file" style="border: 1px solid black;" class="form-control" name="LokasiFile" required autocomplete="new-password">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="alamat" class="col-md-4 col-form-label text-md-end">Album Name</label>
                    <div class="col-md-6">
                        <select class="form-control" style="border: 1px solid black;" name="AlbumID">
                            <option value=""   selected>Pilih Album</option>
                            @foreach ($albums as $item)
                            <option value="{{$item->id}}">{{$item->NamaAlbum}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <input type="hidden" name="UserID" value=" {{ Auth::user()->id }}">

                <div class="row mb-0">
                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn btn-dark">
                            Submit
                        </button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
   </div>
@endsection