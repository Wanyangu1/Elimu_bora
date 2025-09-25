<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // In a real application, you would fetch this data from the database
        $stats = [
            'enrolledCourses' => 5,
            'completedCourses' => 2,
            'hoursLearned' => 24,
            'certificates' => 3,
        ];

        $courses = [
            [
                'id' => 1,
                'title' => 'Web Development Bootcamp',
                'instructor' => 'Sarah Johnson',
                'progress' => 65,
                'rating' => 4.5,
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'
            ],
            [
                'id' => 2,
                'title' => 'Digital Marketing Mastery',
                'instructor' => 'Michael Chen',
                'progress' => 30,
                'rating' => 4.2,
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'
            ],
        ];

        $activities = [
            [
                'icon' => 'play-circle',
                'description' => 'Started new course: Web Development',
                'time' => '2 hours ago'
            ],
            [
                'icon' => 'check-circle',
                'description' => 'Completed module: HTML Fundamentals',
                'time' => '1 day ago'
            ],
        ];

        return view('ninjas.dashboard', compact('stats', 'courses', 'activities'));
    }
}
