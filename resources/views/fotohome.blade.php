@extends('layouts.app')

@section('content')

<div class='container'>
    <h4 class='text-dark text-center my-3'>Daftar Foto {{$albums->NamaAlbum}}</h4>
<hr >
<!---Daftar Foto--->
<div class='container'>
     @foreach ($fotos as $item)
  <div class='card mx-2 my-2   bg-dark' style='float:left'>
    <img src='{{asset('img/'.$item->LokasiFile)}}' class='card-img-top' style='width:250px; height:200px'>
    <div class="card-body">
      <p class="card-title text-light">{{$item->JudulFoto}}</p>
      

      <form action='{{route('likefoto.store')}}' method='POST'>
        @csrf
        <input type='hidden' name='FotoID' value='{{$item->id}}'>
        <button type='submit' class='btn text-light'>
            <i class="fas fa-heart" style="color: red;"></i> {{App\Models\LikeFoto::where('FotoID',$item->id)->count() ?? '0'}}
        </button>

    </form>

      </div>
    </div>
 
  @endforeach
</div>



@endsection


