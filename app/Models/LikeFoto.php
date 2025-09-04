<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LikeFoto extends Model
{
    use HasFactory;

    protected $fillable=[
        'LikeID',
        'FotoID',
        'UserID',
    ];

    public function user(){
        return $this->belongsToMany('user::class');
    }

    
    public function foto(){
        return $this->belongsToMany('foto::class');
    }

}
