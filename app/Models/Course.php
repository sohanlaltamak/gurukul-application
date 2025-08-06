<?php
// app/Models/Course.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_name',
        'class',
        'subject',
        'created',
    ];

    public function classInfo()
    {
        return $this->belongsTo(Classes::class, 'class');
    }

    public function subjectInfo()
    {
        return $this->belongsTo(Subject::class, 'subject');
    }
}
