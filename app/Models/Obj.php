<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obj extends Model
{
    use HasFactory;
    protected $table='objects'; // referer au tableau car ils n'ont pas le meme nom
    protected $fillable = [
        'titre',
        'description',
        'location',
        'date',
        'type',
        'status',
        'user_id',
    ];
    protected $casts = [
        'date'=>'date',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }

}
