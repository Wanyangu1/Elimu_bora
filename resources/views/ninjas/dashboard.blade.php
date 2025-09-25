{{-- dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard | Elimu Shop')

@section('content')
<!-- Dashboard Content -->
<div class="container-fluid p-4">
    <!-- Stats Overview -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-play-circle"></i>
                </div>
                <div class="stat-number">{{ $stats['enrolledCourses'] ?? 5 }}</div>
                <div class="stat-title">Enrolled Courses</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-number">{{ $stats['completedCourses'] ?? 2 }}</div>
                <div class="stat-title">Completed Courses</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-clock"></i>
                </div>
                <div class="stat-number">{{ $stats['hoursLearned'] ?? 24 }}</div>
                <div class="stat-title">Hours Learned</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-award"></i>
                </div>
                <div class="stat-number">{{ $stats['certificates'] ?? 3 }}</div>
                <div class="stat-title">Certificates</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Current Courses -->
        <div class="col-lg-8">
            <div class="dashboard-card" id="my-courses">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">My Courses</h5>
                    <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                </div>

                <div class="row">
                    @foreach($courses ?? [] as $course)
                    <div class="col-md-6 mb-4">
                        <div class="card course-card shadow-sm">
                            <img src="{{ $course['image'] ?? 'https://picsum.photos/400/250?random=' . $loop->index }}" class="card-img-top" alt="{{ $course['title'] ?? 'Course' }}">
                            <div class="card-body">
                                <h6 class="card-title">{{ $course['title'] ?? 'Web Development Bootcamp' }}</h6>
                                <p class="card-text small text-muted">{{ $course['instructor'] ?? 'John Doe' }}</p>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">Progress</small>
                                    <small class="text-primary">{{ $course['progress'] ?? 65 }}%</small>
                                </div>
                                <div class="progress course-progress">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $course['progress'] ?? 65 }}%"></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="{{ route('course.show', $course['id'] ?? 1) }}" class="btn btn-sm btn-primary">Continue</a>
                                    <div class="text-warning small">
                                        <i class="bi bi-star-fill"></i>
                                        <span>{{ $course['rating'] ?? 4.5 }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Fallback if no courses data -->
                    @if(empty($courses))
                    <div class="col-md-6 mb-4">
                        <div class="card course-card shadow-sm">
                            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Web Development">
                            <div class="card-body">
                                <h6 class="card-title">Web Development Bootcamp</h6>
                                <p class="card-text small text-muted">Sarah Johnson</p>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">Progress</small>
                                    <small class="text-primary">65%</small>
                                </div>
                                <div class="progress course-progress">
                                    <div class="progress-bar" role="progressbar" style="width: 65%"></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="{{ route('course.show', 1) }}" class="btn btn-sm btn-primary">Continue</a>
                                    <div class="text-warning small">
                                        <i class="bi bi-star-fill"></i>
                                        <span>4.5</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card course-card shadow-sm">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Digital Marketing">
                            <div class="card-body">
                                <h6 class="card-title">Digital Marketing Mastery</h6>
                                <p class="card-text small text-muted">Michael Chen</p>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">Progress</small>
                                    <small class="text-primary">30%</small>
                                </div>
                                <div class="progress course-progress">
                                    <div class="progress-bar" role="progressbar" style="width: 30%"></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="{{ route('course.show', 2) }}" class="btn btn-sm btn-primary">Continue</a>
                                    <div class="text-warning small">
                                        <i class="bi bi-star-fill"></i>
                                        <span>4.2</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity & Progress -->
        <div class="col-lg-4">
            <!-- Progress Overview -->
            <div class="dashboard-card mb-4">
                <h5 class="mb-4">Learning Progress</h5>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Web Development</span>
                        <span>65%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: 65%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Digital Marketing</span>
                        <span>30%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: 30%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Data Science</span>
                        <span>15%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: 15%"></div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="#" class="btn btn-sm btn-outline-primary">View Detailed Progress</a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="dashboard-card">
                <h5 class="mb-4">Recent Activity</h5>

                <div class="activity-feed">
                    @foreach($activities ?? [] as $activity)
                    <div class="activity-item">
                        <div class="activity-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-{{ $activity['icon'] ?? 'play-circle' }}"></i>
                        </div>
                        <div>
                            <p class="mb-1">{{ $activity['description'] ?? 'Started new course: Web Development' }}</p>
                            <small class="text-muted">{{ $activity['time'] ?? '2 hours ago' }}</small>
                        </div>
                    </div>
                    @endforeach

                    <!-- Fallback if no activities data -->
                    @if(empty($activities))
                    <div class="activity-item">
                        <div class="activity-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-play-circle"></i>
                        </div>
                        <div>
                            <p class="mb-1">Started new course: Web Development</p>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <p class="mb-1">Completed module: HTML Fundamentals</p>
                            <small class="text-muted">1 day ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <div>
                            <p class="mb-1">Posted in discussion: CSS Best Practices</p>
                            <small class="text-muted">2 days ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-award"></i>
                        </div>
                        <div>
                            <p class="mb-1">Earned certificate: JavaScript Basics</p>
                            <small class="text-muted">3 days ago</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
