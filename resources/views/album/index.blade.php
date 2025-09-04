@extends('layouts.app')

@section('content')
<div class="container ">

  <div class='row justify-content-center'>
    <div class='col-md-10'>
    <a class='btn btn-dark my-2 btn-sm' href={{route('album.create')}}>Add album</a>
    
      <div class='card-header bg-dark text-light  text-center'>Album List</div>
      <div class="card-body">
<table class="table text-center table-secondary table-bordered">
    <thead> 
      <tr>
        <th scope="col">No</th>
        <th scope="col">Album Name</th>
        <th scope="col">Description</th>
        <th scope="col ">Date</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
        <?php $no=1?>
        @foreach($albums as $item)
      <tr>
        <th scope="row">{{$no++}}</th>
        <td>{{$item->NamaAlbum}}</td>
        <td>{{$item->Deskripsi}}</td>
        <td>{{$item->created_at}}</td>
        <td>
          <form action="{{route('album.destroy', $item->id)}}" method='POST'>
            <a href='{{route('album.show', $item->id)}}' class='btn btn-sm btn-success'>Show</a>
            <a href='{{route('album.edit', $item->id)}}' class='btn btn-sm btn-dark '>Edit</a>
            @csrf
            @method('DELETE')

            <button type='submit' class='btn btn-danger btn-sm btn-group' onclick= "return confirm('Yakin menghapus data ini')">Delete</button>

          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>  
      </div>
</div>
@endsection
