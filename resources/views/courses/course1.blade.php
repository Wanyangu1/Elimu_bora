{{-- resources/views/courses/course1.blade.php --}}
@extends('layouts.app')

@section('title', 'Web Development Bootcamp | Elimu Shop')

@section('content')
    <!-- Course Header -->
    <div class="course-header text-white py-5" style="background: linear-gradient(135deg, #4361ee, #3a0ca3);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-white">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#my-courses" class="text-white">My Courses</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Web Development</li>
                </ol>
            </nav>
            <h1>Web Development Bootcamp</h1>
            <p class="lead">Learn HTML, CSS, JavaScript, and modern frameworks from scratch</p>
            <div class="progress mt-4" style="height: 8px;">
                <div class="progress-bar" style="width: 65%; background-color: #4361ee;"></div>
            </div>
            <p class="mt-2">65% Complete</p>
        </div>
    </div>

    <!-- Course Content -->
    <div class="container py-5">
        <div class="row">
            <!-- Modules List -->
            <div class="col-lg-8">
                <h3 class="mb-4">Course Modules</h3>

                <!-- Module 1 -->
                <div class="card module-card mb-3 shadow-sm border-0 rounded-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Module 1: HTML Fundamentals</h5>
                            <p class="card-text">Learn the building blocks of web development</p>
                            <span class="badge bg-success">Completed</span>
                        </div>
                        <a href="#" class="btn btn-outline-primary">Review</a>
                    </div>
                </div>

                <!-- Module 2 -->
                <div class="card module-card mb-3 shadow-sm border-0 rounded-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Module 2: CSS Styling</h5>
                            <p class="card-text">Make your websites beautiful and responsive</p>
                            <span class="badge bg-success">Completed</span>
                        </div>
                        <a href="#" class="btn btn-outline-primary">Review</a>
                    </div>
                </div>

                <!-- Module 3 -->
                <div class="card module-card mb-3 shadow-sm border-0 rounded-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Module 3: JavaScript Basics</h5>
                            <p class="card-text">Add interactivity to your websites</p>
                            <span class="badge bg-warning">In Progress</span>
                        </div>
                        <a href="#" class="btn btn-primary">Continue</a>
                    </div>
                </div>

                <!-- Module 4 -->
                <div class="card module-card mb-3 shadow-sm border-0 rounded-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Module 4: Advanced JavaScript</h5>
                            <p class="card-text">Dive deeper into JavaScript concepts</p>
                            <span class="badge bg-secondary">Upcoming</span>
                        </div>
                        <button class="btn btn-outline-secondary" disabled>Start</button>
                    </div>
                </div>
            </div>

            <!-- Course Info Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body">
                        <h5 class="card-title">Course Information</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Instructor:</span>
                                <span>Sarah Johnson</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Duration:</span>
                                <span>8 weeks</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Lessons:</span>
                                <span>24</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Level:</span>
                                <span>Beginner</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Rating:</span>
                                <span>4.5/5.0</span>
                            </li>
                        </ul>
                        <div class="mt-3">
                            <a href="#" class="btn btn-primary w-100">Continue Learning</a>
                            <a href="#" class="btn btn-outline-secondary w-100 mt-2">Download Resources</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
