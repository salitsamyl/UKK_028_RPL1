@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class='text-center my-3'>Album Data</h3>
    <a class='btn btn-dark' href={{route('album.index')}}>Back</a>

      <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-light text-center">Add album data</div>

                <div class="card-body"  style="border: 1px solid black;">
                    <form method="POST" action="{{ route('album.update',$albums->id) }}">
                        @csrf
                        @method('PUT')

                        <input type='hidden' name='UserID' value='{{Auth::user()->id}}'>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">Album Name</label>

                            <div class="col-md-6">
                                <input id="email" type="text"  style="border: 1px solid black;" class="form-control @error('email') is-invalid @enderror" name="NamaAlbum" value="{{ $albums->NamaAlbum }}" required autocomplete="email" autofocus>

                                @error('email') 
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                     
                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">Description</label>

                            <div class="col-md-6">
                                <input id="email" type="text"  style="border: 1px solid black;" class="form-control @error('email') is-invalid @enderror" name="Deskripsi" value="{{ $albums->Deskripsi }}" required autocomplete="email" autofocus>

                                @error('email') 
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                       

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-dark">
                                    {{ __('upload') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
