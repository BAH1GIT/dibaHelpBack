<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'mission_id',
        'offre_id',
        'liberable',
        'pourcent_com',
        'net_paye',
        'montant',
        'commission',
        'statut'
    ];
    public function clients()
    {
        return $this->belongsTo(User::class,'client_id');
    }
     public function offre()
    {
        return $this->belongsTo(Offre::class,'offre_id');
    }

     public function mission()
    {
        return $this->hasOne(mission::class,'misson_id');
    }
}
