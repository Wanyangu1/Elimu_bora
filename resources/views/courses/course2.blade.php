{{-- course2.blade.php --}}
@extends('layouts.app')

@section('title', 'Digital Marketing Mastery | Elimu Shop')

@section('styles')
<style>
    .course-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem 0;
        position: relative;
        overflow: hidden;
    }

    .course-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,192C672,181,768,139,864,138.7C960,139,1056,181,1152,181.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
        background-size: cover;
        background-position: bottom;
    }

    .module-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .module-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .module-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 20px;
        display: flex;
        justify-content: between;
        align-items: center;
    }

    .progress-bar {
        background-color: var(--primary-color);
    }

    .lesson-item {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        transition: background-color 0.2s ease;
    }

    .lesson-item:hover {
        background-color: #f8f9fa;
    }

    .lesson-item:last-child {
        border-bottom: none;
    }

    .lesson-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .completed .lesson-icon {
        background-color: var(--success-color);
        color: white;
    }

    .current .lesson-icon {
        background-color: var(--primary-color);
        color: white;
    }

    .upcoming .lesson-icon {
        background-color: #e9ecef;
        color: #6c757d;
    }

    .instructor-card {
        border-left: 4px solid var(--primary-color);
    }

    .resource-card {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }

    .resource-card:hover {
        border-color: var(--primary-color);
        background-color: #f8f9fa;
    }

    .breadcrumb-item a {
        text-decoration: none;
    }

    .stats-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }

    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-color);
    }
</style>
@endsection

@section('content')
    <!-- Course Header -->
    <div class="course-header">
        <div class="container position-relative">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-white-50">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="#my-courses" class="text-white-50">My Courses</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Digital Marketing</li>
                </ol>
            </nav>
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold">Digital Marketing Mastery</h1>
                    <p class="lead mb-4">Master SEO, content marketing, social media campaigns, and analytics to grow any business</p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-light text-dark fs-6"><i class="bi bi-clock me-1"></i> 6 weeks</span>
                        <span class="badge bg-light text-dark fs-6"><i class="bi bi-bar-chart me-1"></i> Intermediate</span>
                        <span class="badge bg-light text-dark fs-6"><i class="bi bi-star-fill me-1 text-warning"></i> 4.2/5.0</span>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="bg-white bg-opacity-20 rounded p-3">
                        <h5 class="mb-2">Course Progress</h5>
                        <div class="progress mb-2" style="height: 10px;">
                            <div class="progress-bar" style="width: {{ $course['progress'] ?? 30 }}%"></div>
                        </div>
                        <p class="mb-0">{{ $course['progress'] ?? 30 }}% Complete</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content -->
    <div class="container py-5">
        <div class="row">
            <!-- Modules List -->
            <div class="col-lg-8">
                <h3 class="mb-4 border-bottom pb-2">Course Modules</h3>

                <!-- Module 1 -->
                <div class="card module-card">
                    <div class="module-header">
                        <h5 class="mb-0">Module 1: Digital Marketing Fundamentals</h5>
                        <span class="badge bg-success">Completed</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="lesson-item completed">
                            <div class="lesson-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Introduction to Digital Marketing</h6>
                                <p class="mb-0 text-muted small">Understanding the digital landscape</p>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                        <div class="lesson-item completed">
                            <div class="lesson-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Customer Journey Mapping</h6>
                                <p class="mb-0 text-muted small">Tracking the customer experience</p>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                        <div class="lesson-item completed">
                            <div class="lesson-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Setting Marketing Objectives</h6>
                                <p class="mb-0 text-muted small">Defining SMART goals</p>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                    </div>
                </div>

                <!-- Module 2 -->
                <div class="card module-card">
                    <div class="module-header">
                        <h5 class="mb-0">Module 2: Search Engine Optimization (SEO)</h5>
                        <span class="badge bg-warning">In Progress</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="lesson-item completed">
                            <div class="lesson-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">SEO Fundamentals</h6>
                                <p class="mb-0 text-muted small">How search engines work</p>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                        <div class="lesson-item completed">
                            <div class="lesson-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Keyword Research Strategies</h6>
                                <p class="mb-0 text-muted small">Finding the right keywords</p>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>
                        <div class="lesson-item current">
                            <div class="lesson-icon">
                                <i class="bi bi-play-fill"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">On-Page Optimization</h6>
                                <p class="mb-0 text-muted small">Optimizing website content</p>
                            </div>
                            <a href="#" class="btn btn-primary btn-sm">Continue</a>
                        </div>
                        <div class="lesson-item upcoming">
                            <div class="lesson-icon">
                                <i class="bi bi-lock"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Technical SEO</h6>
                                <p class="mb-0 text-muted small">Website structure and performance</p>
                            </div>
                            <span class="badge bg-secondary">Upcoming</span>
                        </div>
                    </div>
                </div>

                <!-- Module 3 -->
                <div class="card module-card">
                    <div class="module-header">
                        <h5 class="mb-0">Module 3: Content Marketing</h5>
                        <span class="badge bg-secondary">Upcoming</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="lesson-item upcoming">
                            <div class="lesson-icon">
                                <i class="bi bi-lock"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Content Strategy Development</h6>
                                <p class="mb-0 text-muted small">Planning your content calendar</p>
                            </div>
                            <span class="badge bg-secondary">Upcoming</span>
                        </div>
                        <div class="lesson-item upcoming">
                            <div class="lesson-icon">
                                <i class="bi bi-lock"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Blogging for Business</h6>
                                <p class="mb-0 text-muted small">Creating engaging blog content</p>
                            </div>
                            <span class="badge bg-secondary">Upcoming</span>
                        </div>
                        <div class="lesson-item upcoming">
                            <div class="lesson-icon">
                                <i class="bi bi-lock"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Video Marketing</h6>
                                <p class="mb-0 text-muted small">Leveraging video content</p>
                            </div>
                            <span class="badge bg-secondary">Upcoming</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Info Sidebar -->
            <div class="col-lg-4">
                <!-- Instructor Card -->
                <div class="card instructor-card mb-4">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80"
                                 alt="Instructor" class="rounded-circle mb-3" width="100" height="100">
                            <h5 class="card-title">Michael Chen</h5>
                            <p class="text-muted">Digital Marketing Expert</p>
                        </div>
                        <p class="card-text">With over 10 years of experience in digital marketing, Michael has helped numerous businesses grow their online presence and revenue.</p>
                        <div class="d-grid">
                            <a href="#" class="btn btn-outline-primary">Message Instructor</a>
                        </div>
                    </div>
                </div>

                <!-- Course Stats -->
                <div class="stats-card">
                    <i class="bi bi-play-circle fs-1 text-primary mb-2"></i>
                    <div class="stats-number">{{ $course['lessons'] ?? 18 }}</div>
                    <p class="text-muted">Total Lessons</p>
                </div>

                <!-- Resources -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Course Resources</h5>
                    </div>
                    <div class="card-body">
                        <div class="resource-card">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-pdf fs-4 text-danger me-3"></i>
                                <div>
                                    <h6 class="mb-1">Digital Marketing Checklist</h6>
                                    <p class="mb-0 small text-muted">PDF • 2.4 MB</p>
                                </div>
                            </div>
                        </div>
                        <div class="resource-card">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-spreadsheet fs-4 text-success me-3"></i>
                                <div>
                                    <h6 class="mb-1">SEO Keyword Template</h6>
                                    <p class="mb-0 small text-muted">Excel • 1.1 MB</p>
                                </div>
                            </div>
                        </div>
                        <div class="resource-card">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-link-45deg fs-4 text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-1">Useful Tools & Resources</h6>
                                    <p class="mb-0 small text-muted">Link Collection</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">Download All Resources</a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="#" class="btn btn-primary">
                                <i class="bi bi-play-circle me-2"></i>Continue Learning
                            </a>
                            <a href="#" class="btn btn-outline-secondary">
                                <i class="bi bi-chat-dots me-2"></i>Course Discussion
                            </a>
                            <a href="#" class="btn btn-outline-secondary">
                                <i class="bi bi-question-circle me-2"></i>Ask a Question
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Simple animation for lesson items
    document.addEventListener('DOMContentLoaded', function() {
        const lessonItems = document.querySelectorAll('.lesson-item');
        lessonItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';

            setTimeout(() => {
                item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 100);
        });

        // Mark current lesson as active
        const currentLesson = document.querySelector('.lesson-item.current');
        if (currentLesson) {
            currentLesson.classList.add('border-start', 'border-3', 'border-primary');
        }
    });
</script>
@endsection
