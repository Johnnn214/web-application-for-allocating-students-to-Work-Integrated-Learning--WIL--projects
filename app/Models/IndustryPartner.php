<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndustryPartner extends Model
{   
    protected $fillable = [
        'user_id',
        
    ];

    use HasFactory; 
    public function projects(){
        return $this->hasMany(Project::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    
}
