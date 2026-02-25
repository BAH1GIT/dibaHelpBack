<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    //relation client

    public function missions()
    {
        return $this->hasMany(Mission::class, 'client_id');
    }

    public function payementEnvoye()
    {
        return $this->hasMany(Paiement::class, 'client_id');
    }

    //relation executant

    public function offres()
    {
        return $this->hasMany(Offre::class, 'executant_id');
    }

    public function payementRecu()
    {
        return $this->hasMany(Paiement::class, 'executant_id');
    }
    public function conclusion()
    {
        return $this->hasMany(Conclusion::class);
    }



    public  function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isClient()
    {
        return $this->role === 'client';
    }

    public function isExecutant()
    {
        return $this->role === 'executant';
    }
}
