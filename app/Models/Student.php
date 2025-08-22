<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;


// ✅ Correct


class Student extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'student_code',
        'name',
        'gender',
        'age',
        'score',
        'grade',
        'class',
        'class_teacher_id'
    ];

    public function classTeacher()
    {
        return $this->belongsTo(Teacher::class, 'class_teacher_id');
    }

    protected  static function boot()
    {
        parent::boot();
        static::creating(function ($student) {
            $student->student_code = self::generateStudentCode();
        });
    }

    public static function generateStudentCode(){
        $lastcode = DB::table('students')->where('student_code','like','S%')
            ->orderbyDesc('student_code')->value('student_code');

        if($lastcode){
            $number = (int) substr($lastcode,1);

            $newNumber = $number + 1;
        }
        else{
            $newNumber = 1;
        }
        return 'S' . str_pad($newNumber,3,0,STR_PAD_LEFT);
    }


}
