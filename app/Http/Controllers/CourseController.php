<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function show($id)
    {
        // In a real application, you would fetch course data from the database
        $courseData = [
            1 => [
                'title' => 'Web Development Bootcamp',
                'instructor' => 'Sarah Johnson',
                'description' => 'Learn HTML, CSS, JavaScript, and modern frameworks from scratch',
                'progress' => 65,
                'duration' => '8 weeks',
                'lessons' => 24,
                'level' => 'Beginner',
                'rating' => 4.5
            ],
            2 => [
                'title' => 'Digital Marketing Mastery',
                'instructor' => 'Michael Chen',
                'description' => 'Master SEO, content marketing, and social media campaigns',
                'progress' => 30,
                'duration' => '6 weeks',
                'lessons' => 18,
                'level' => 'Intermediate',
                'rating' => 4.2
            ]
        ];

        $course = $courseData[$id] ?? $courseData[1];
        $course['id'] = $id;

        return view("courses.course{$id}", compact('course'));
    }
}
