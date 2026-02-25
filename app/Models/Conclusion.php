<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conclusion extends Model
{
     protected $fillable=[
    'mission_id', 'executant_id','client_id', 'rating', 'comment', 'validate'
   ];

   public function missions()
   {
    return $this->belongsTo(Mission::class,'mission_id');
   }

    public function users()
   {
    return $this->belongsTo(User::class);
   }
}
