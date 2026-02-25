<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;
        protected $fillable=[
        'client_id', 'title',  'description', 'budget_min','budget_max', 'date_limit', 'status'
    ];

    public function clients()
    {
        return $this->belongsTo(User::class,'client_id');
    }
    public function conclusion()
    {
        return $this->hasOne(Conclusion::class);
    }
}
