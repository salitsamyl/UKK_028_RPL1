<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    use HasFactory;
    protected $fillable=[
        'FotoID',
        'UserID',
        'IsiKomentar',
        'TanggalKomentar',
    ];

    public function Foto(){
        return $this->belongsTo('Foto::class');

    }

    public function user(){
        return $this->belongsTo('user ::class');

    }

}
