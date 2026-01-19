<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use App\Models\Exam;
use App\Models\Schedule;
use App\Models\Course;

class MainController extends Controller
{
    public function index()
    {
        // Get all published exams
        $publishedExams = Exam::where('status', 'published')->get();
        
        // Get all courses for filtering
        $courses = Course::all();
        
        return view('student.index', compact('publishedExams', 'courses'));
    }

    public function getSchedules(Request $request)
    {
        $examId = $request->exam_id;
        $courseId = $request->course_id;

        $query = Schedule::with(['subject', 'room', 'proctor', 'section.course', 'exam'])
            ->whereHas('exam', function($q) {
                $q->where('status', 'published');
            });

        if ($examId) {
            $query->where('exam_id', $examId);
        }

        if ($courseId) {
            $query->whereHas('section', function($q) use ($courseId) {
                $q->where('course_id', $courseId);
            });
        }

        $schedules = $query->orderBy('exam_date')
                          ->orderBy('start_time')
                          ->get();

        return response()->json($schedules);
    }
}
