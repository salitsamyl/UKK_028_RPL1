<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'NamaAlbum',
        'Deskripsi',
        'UserID',

    ];

    public function user(){
        return $this->belongsTo('user::class');

    }

    public function fotos(){
        return $this->hasMany('Fotos::class');
    }
}