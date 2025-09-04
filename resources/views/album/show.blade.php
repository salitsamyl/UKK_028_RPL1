@extends('layouts.app')

@section('content')
<div class='container'>

    <h3>Album : {{$album->NamaAlbum}}</h3>

    @foreach($foto as $item)

    <div class='card  float-start mx-2 my-2 bg-dark '' >
        <img src='{{asset('img/'.$item->LokasiFile)}}' class='card-img-top' style='width:260px;height:200px'>

        <div class='card-body bg-'>
            <p class='card-text text-light'>{{$item->JudulFoto}}</p >
        </div>
    </div>
    @endforeach
</div>      
@endsection