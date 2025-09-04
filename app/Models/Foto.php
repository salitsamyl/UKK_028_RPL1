<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;
    protected $fillable = [
        'JudulFoto',
        'DeskripsiFoto',
        'TanggalUnggah',
        'LokasiFile',
        'AlbumID',   
        'UserID',
        ];

        
    public function album(){
        return $this->belongsTo('Album::class');

    }

    public function KomentarFotos(){
        return $this->hasMany('KomentarFotos::class');
    }

    public function user(){
        return $this->belongsTo('user::class');

    }

    
    public function LIkeFotos(){
        return $this->belongsToMany('LikeFoto::class');
    }
}
