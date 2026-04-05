<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'student_id',
        'justification',
    ];

    public function project(){
        return $this->belongsTo(Project::class);
    }

    public function student(){
    return $this->belongsTo(Student::class, 'student_id');
    }
}
