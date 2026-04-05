<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'industry_partner_id',
        'description',
        'team_size',
        'trimester',
        'year',
    ];
    
    use HasFactory;
    public function industryPartner(){
        return $this->belongsTo(IndustryPartner::class);
    }

    public function projectApplications(){
        return $this->hasMany(ProjectApplication::class);
    }

    public function projectRoles(){
        return $this->hasMany(Role::class, 'project_roles');
    }
    
    public function projectFiles()
    {
        return $this->hasMany(ProjectFile::class);
    }
}
