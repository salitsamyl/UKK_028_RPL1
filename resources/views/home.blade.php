@extends('layouts.app')

@section('content')


<div class="b-example-divider"></div>

  <div class="container col-xxl-8 px-4 py-5">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
      <div class="col-10 col-sm-8 col-lg-6">
        <img src="{{asset('img/sl.png')}}" class="d-block mx-lg-auto img-fluid" alt="Bootstrap Themes" width="400" height="300" loading="lazy">
      </div>
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">Welcome :3</h1>
        <p class="lead">Login to like and upload interesting photos on this website</p>
     
      </div>
    </div>
  </div>

<!---Daftar Foto--->

<div class='container'>
  @foreach ($fotos as $item)
  <div class='card mx-2 my-3 bg-dark ' style='float:left'>
    <img src='{{asset('img/'.$item->LokasiFile)}}' class='card-img-top ' style='width:260px; height:250px'>
    <div class="card-body">
      <p class="card-title text-light">{{$item->JudulFoto}}</p>
      
      <form action='{{route('likefoto.store')}}' method='POST'>
        @csrf
        <input type='hidden' name='FotoID' value='{{$item->id}}'>
        <button type='submit' class='btn text-light'>
            <i class="fas fa-heart " style="color: red; "></i> {{App\Models\LikeFoto::where('FotoID',$item->id)->count() ?? '0'}}
        </button>
    </form>
    

    </div>
  </div>
  @endforeach
</div>
@endsection


