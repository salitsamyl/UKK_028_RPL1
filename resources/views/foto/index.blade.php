@extends('layouts.app')

@section('content')

@foreach ($fotos as $item)
    
<div class='container'>

    
    <div class='card mx-2 ms-2 mb-3 bg-dark' style='float:left '>
        <img src='{{asset('img/'.$item->LokasiFile)}}' class='img-thumbnail' style='width:260px; height:200px'>
        <form action='{{route('foto.destroy', $item->id)}}' method='POST' class='text-center'>

            @csrf
            @method('DELETE')
        
        

            <button type='submit' class='btn btn-outline-light btn-sm' onclick="return confirm('Yakin menghapus data ini?')">delete</button>
        </form>
    </div>
    
    </div>
    @endforeach
@endsection