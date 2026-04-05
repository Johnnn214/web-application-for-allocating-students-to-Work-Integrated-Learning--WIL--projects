<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{   
    protected $fillable = [
        'user_id',
        'gpa' 
    ];
    use HasFactory;

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function projectApplications(){
        return $this->hasMany(ProjectApplication::class);
    }

    public function roles(){
        return $this->hasMany(Role::class);
    }

    public function projectroles(){
        return $this->hasOne(ProjectRole::class);
    }
}
