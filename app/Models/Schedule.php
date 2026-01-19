<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'exam_id',
        'exam_date',
        'proctor_id',
        'section_id',
        'room_id',
        'subject_id',
        'year_level',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime'
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function proctor()
    {
        return $this->belongsTo(Proctor::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
