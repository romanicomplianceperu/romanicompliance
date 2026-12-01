<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSurvey;

class SurveyController extends Controller
{
    public function show(Course $course)
    {
        $ready = CourseSurvey::ensureTable();
        $surveys = $ready ? CourseSurvey::where('course_id', $course->id)->latest()->get() : collect();

        $averages = [];
        foreach (CourseSurvey::RATINGS as $key => $label) {
            $vals = $surveys->map(fn ($s) => $s->ratings[$key] ?? null)->filter();
            $averages[$key] = $vals->isEmpty() ? null : round($vals->avg(), 2);
        }

        $g = $surveys->map(fn ($s) => $s->ratings[CourseSurvey::OVERALL] ?? null)->filter();

        return view('admin.courses.survey', [
            'general' => $g->isEmpty() ? null : round($g->avg(), 2),
            'course' => $course,
            'surveys' => $surveys,
            'averages' => $averages,
            'recommend' => $surveys->whereNotNull('recommend')->count() ? round($surveys->where('recommend', true)->count() * 100 / $surveys->whereNotNull('recommend')->count()) : null,
        ]);
    }
}
