<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// ✅ Correct


class Teacher extends Authenticatable
{
    //
    use HasFactory;
    use Notifiable;


    protected $fillable = [
        'teacher_code',
        'name',
        'gender',
        'age',
        'subject',
        'handled_classes',
        'email',
        'password'
    ];

    protected $hidden = ['password', 'remember_token',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_teacher_id');
    }

}
