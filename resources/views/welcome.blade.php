<?php
// index.php - Elimu Shop Landing Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elimu Shop | Premium E-Learning Platform</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #4361ee;
      --secondary-color: #3a0ca3;
      --accent-color: #4cc9f0;
      --light-color: #f8f9fa;
      --dark-color: #212529;
      --success-color: #4bb543;
      --warning-color: #ffc107;
      --gradient: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }

    body {
      font-family: 'Poppins', sans-serif;
      color: var(--dark-color);
      line-height: 1.6;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
    }

    .hero-section {
      background: var(--gradient);
      color: white;
      padding: 100px 0;
      position: relative;
      overflow: hidden;
    }

    .hero-section::before {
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

    .section-title {
      position: relative;
      margin-bottom: 3rem;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: var(--gradient);
      border-radius: 2px;
    }

    .feature-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: none;
      border-radius: 12px;
      overflow: hidden;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .course-card {
      transition: transform 0.3s ease;
      border: none;
      border-radius: 12px;
      overflow: hidden;
    }

    .course-card:hover {
      transform: translateY(-5px);
    }

    .role-card {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
      height: 100%;
    }

    .role-card:hover {
      transform: translateY(-5px);
    }

    .btn-primary {
      background: var(--gradient);
      border: none;
      border-radius: 30px;
      padding: 10px 30px;
      font-weight: 500;
    }

    .btn-primary:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }

    .stats-section {
      background: var(--light-color);
    }

    .stat-item {
      text-align: center;
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--primary-color);
    }

    .testimonial-card {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      margin: 1rem;
    }

    .testimonial-img {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      object-fit: cover;
      margin: 0 auto 1rem;
    }

    .footer {
      background: var(--dark-color);
      color: white;
      padding: 3rem 0 1rem;
    }

    .scroll-to-top {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: var(--gradient);
      color: white;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      opacity: 0;
      transition: opacity 0.3s ease;
      z-index: 1000;
    }

    .scroll-to-top.show {
      opacity: 1;
    }
  </style>
</head>
<body>

  <!-- Scroll to top button -->
  <div class="scroll-to-top" id="scrollToTop">
    <i class="bi bi-chevron-up"></i>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
      <a class="navbar-brand" href="#">
        <i class="bi bi-book-half me-2"></i>Elimu Shop
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#courses">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="#roles">Roles</a></li>
          <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <li class="nav-item"><a class="btn btn-primary ms-3" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Get Started</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="home" class="hero-section">
    <div class="container position-relative">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="display-4 fw-bold mb-4">Learn Without Limits</h1>
          <p class="lead mb-4">Elimu Shop offers a comprehensive e-learning platform with role-based access, interactive courses, and expert instructors to help you achieve your educational goals.</p>
          <div class="d-flex flex-wrap gap-3">
            <a href="#courses" class="btn btn-light btn-lg">Explore Courses</a>
            <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
          </div>
        </div>
        <div class="col-lg-6 text-center">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="E-Learning" class="img-fluid rounded shadow">
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="py-5 stats-section">
    <div class="container">
      <div class="row text-center">
        <div class="col-md-3 col-6 stat-item">
          <div class="stat-number">10,000+</div>
          <p class="text-muted">Active Learners</p>
        </div>
        <div class="col-md-3 col-6 stat-item">
          <div class="stat-number">500+</div>
          <p class="text-muted">Courses</p>
        </div>
        <div class="col-md-3 col-6 stat-item">
          <div class="stat-number">200+</div>
          <p class="text-muted">Expert Instructors</p>
        </div>
        <div class="col-md-3 col-6 stat-item">
          <div class="stat-number">95%</div>
          <p class="text-muted">Satisfaction Rate</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="py-5 bg-white">
    <div class="container">
      <h2 class="text-center section-title">Why Choose Elimu Shop?</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card feature-card h-100">
            <div class="card-body text-center p-4">
              <div class="feature-icon mb-3">
                <i class="bi bi-laptop fs-1 text-primary"></i>
              </div>
              <h5 class="card-title">Flexible Learning</h5>
              <p class="card-text text-muted">Access courses anytime, anywhere with our responsive platform. Learn at your own pace with lifetime access to course materials.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card h-100">
            <div class="card-body text-center p-4">
              <div class="feature-icon mb-3">
                <i class="bi bi-book fs-1 text-success"></i>
              </div>
              <h5 class="card-title">Wide Range of Courses</h5>
              <p class="card-text text-muted">From technology to business, explore our ever-growing course library with new content added regularly.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card h-100">
            <div class="card-body text-center p-4">
              <div class="feature-icon mb-3">
                <i class="bi bi-people fs-1 text-danger"></i>
              </div>
              <h5 class="card-title">Expert Instructors</h5>
              <p class="card-text text-muted">Learn from industry experts with real-world experience who are passionate about sharing their knowledge.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card h-100">
            <div class="card-body text-center p-4">
              <div class="feature-icon mb-3">
                <i class="bi bi-graph-up fs-1 text-warning"></i>
              </div>
              <h5 class="card-title">Progress Tracking</h5>
              <p class="card-text text-muted">Monitor your learning journey with detailed progress reports and personalized recommendations.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card h-100">
            <div class="card-body text-center p-4">
              <div class="feature-icon mb-3">
                <i class="bi bi-chat-dots fs-1 text-info"></i>
              </div>
              <h5 class="card-title">Interactive Community</h5>
              <p class="card-text text-muted">Connect with fellow learners, ask questions, and participate in discussions to enhance your learning experience.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card h-100">
            <div class="card-body text-center p-4">
              <div class="feature-icon mb-3">
                <i class="bi bi-award fs-1 text-secondary"></i>
              </div>
              <h5 class="card-title">Certification</h5>
              <p class="card-text text-muted">Earn recognized certificates upon course completion to showcase your skills to employers and peers.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Courses Section -->
  <section id="courses" class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center section-title">Popular Courses</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card course-card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Web Development">
            <div class="card-body">
              <div class="d-flex justify-content-between mb-2">
                <span class="badge bg-primary">Beginner</span>
                <span class="text-warning">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-half"></i>
                  <span class="text-muted ms-1">4.5</span>
                </span>
              </div>
              <h5 class="card-title">Web Development Bootcamp</h5>
              <p class="card-text text-muted">Learn HTML, CSS, JavaScript, and modern frameworks from scratch. Build real-world projects.</p>
              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="fw-bold text-primary">$89.99</span>
                <a href="#" class="btn btn-primary btn-sm">Enroll Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card course-card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Digital Marketing">
            <div class="card-body">
              <div class="d-flex justify-content-between mb-2">
                <span class="badge bg-success">Intermediate</span>
                <span class="text-warning">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star"></i>
                  <span class="text-muted ms-1">4.0</span>
                </span>
              </div>
              <h5 class="card-title">Digital Marketing Mastery</h5>
              <p class="card-text text-muted">Master SEO, content marketing, social media campaigns, and analytics to grow any business.</p>
              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="fw-bold text-primary">$79.99</span>
                <a href="#" class="btn btn-primary btn-sm">Enroll Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card course-card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Data Science">
            <div class="card-body">
              <div class="d-flex justify-content-between mb-2">
                <span class="badge bg-danger">Advanced</span>
                <span class="text-warning">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <span class="text-muted ms-1">5.0</span>
                </span>
              </div>
              <h5 class="card-title">Data Science & Machine Learning</h5>
              <p class="card-text text-muted">Learn Python, machine learning algorithms, data visualization, and analytics techniques.</p>
              <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="fw-bold text-primary">$99.99</span>
                <a href="#" class="btn btn-primary btn-sm">Enroll Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-5">
        <a href="#" class="btn btn-outline-primary">View All Courses</a>
      </div>
    </div>
  </section>

  <!-- Role-Based Functionality Section -->
  <section id="roles" class="py-5 bg-white">
    <div class="container">
      <h2 class="text-center section-title">Role-Based Experience</h2>
      <p class="text-center text-muted mb-5">Elimu Shop offers tailored experiences based on your role in the learning ecosystem.</p>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="role-card">
            <div class="text-center mb-4">
              <i class="bi bi-person-circle fs-1 text-primary"></i>
            </div>
            <h4 class="text-center mb-3">Student</h4>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Access to all enrolled courses</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Progress tracking and certificates</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Interactive quizzes and assignments</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Discussion forums with peers and instructors</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Personalized learning recommendations</li>
            </ul>
            <div class="text-center mt-4">
              <a href="#" class="btn btn-primary">Join as Student</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="role-card">
            <div class="text-center mb-4">
              <i class="bi bi-person-badge fs-1 text-success"></i>
            </div>
            <h4 class="text-center mb-3">Instructor</h4>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Course creation and management tools</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Student progress monitoring</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Revenue sharing and payment tracking</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Communication tools for student engagement</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Analytics and performance insights</li>
            </ul>
            <div class="text-center mt-4">
              <a href="#" class="btn btn-success">Become an Instructor</a>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="role-card">
            <div class="text-center mb-4">
              <i class="bi bi-building fs-1 text-warning"></i>
            </div>
            <h4 class="text-center mb-3">Administrator</h4>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Platform management and user oversight</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Content moderation and quality control</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Analytics and reporting dashboard</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Financial management and payout processing</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>System configuration and customization</li>
            </ul>
            <div class="text-center mt-4">
              <a href="#" class="btn btn-warning">Admin Portal</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section id="testimonials" class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center section-title">What Our Students Say</h2>
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <div class="testimonial-card text-center">
                  <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Student" class="testimonial-img">
                  <h5>Sarah Johnson</h5>
                  <p class="text-muted fst-italic">"The Web Development course transformed my career. The instructors were knowledgeable and the platform was easy to use. I landed a job as a front-end developer within 3 months!"</p>
                  <div class="text-warning">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="testimonial-card text-center">
                  <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Student" class="testimonial-img">
                  <h5>Michael Chen</h5>
                  <p class="text-muted fst-italic">"As an instructor, I found the platform incredibly intuitive. The tools provided helped me create engaging content and connect with my students effectively. The revenue sharing model is fair and transparent."</p>
                  <div class="text-warning">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="testimonial-card text-center">
                  <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Student" class="testimonial-img">
                  <h5>Emma Rodriguez</h5>
                  <p class="text-muted fst-italic">"The Data Science course exceeded my expectations. The practical projects and real-world examples made complex concepts easy to understand. I've already applied what I learned to my current job."</p>
                  <div class="text-warning">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-5 bg-white">
    <div class="container">
      <h2 class="text-center section-title">Get in Touch</h2>
      <p class="text-center text-muted mb-5">We'd love to hear from you! Reach out for inquiries, support, or partnerships.</p>

      <div class="row justify-content-center">
        <div class="col-lg-8">
          <form class="row g-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Your Name</label>
              <input type="text" class="form-control" id="name" required>
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label">Your Email</label>
              <input type="email" class="form-control" id="email" required>
            </div>
            <div class="col-12">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" class="form-control" id="subject" required>
            </div>
            <div class="col-12">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" rows="5" required></textarea>
            </div>
            <div class="col-12 text-center">
              <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4">
          <h5><i class="bi bi-book-half me-2"></i>Elimu Shop</h5>
          <p>Your premier destination for quality e-learning experiences. Empowering learners and instructors worldwide.</p>
          <div class="d-flex gap-3">
            <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
            <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
            <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
            <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
          </div>
        </div>
        <div class="col-lg-2 col-md-6 mb-4">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="#home" class="text-white text-decoration-none">Home</a></li>
            <li><a href="#features" class="text-white text-decoration-none">Features</a></li>
            <li><a href="#courses" class="text-white text-decoration-none">Courses</a></li>
            <li><a href="#testimonials" class="text-white text-decoration-none">Testimonials</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
          <h5>Popular Courses</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white text-decoration-none">Web Development</a></li>
            <li><a href="#" class="text-white text-decoration-none">Digital Marketing</a></li>
            <li><a href="#" class="text-white text-decoration-none">Data Science</a></li>
            <li><a href="#" class="text-white text-decoration-none">Graphic Design</a></li>
          </ul>
        </div>
        <div class="col-lg-3 mb-4">
          <h5>Contact Info</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>123 Learning Street, Edu City</li>
            <li class="mb-2"><i class="bi bi-telephone me-2"></i>+1 (555) 123-4567</li>
            <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@elimushop.com</li>
          </ul>
        </div>
      </div>
      <hr class="mt-4 mb-4">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
          <p class="mb-0">&copy; <?php echo date('Y'); ?> Elimu Shop. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
          <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
          <a href="#" class="text-white text-decoration-none">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Login Modal -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="loginModalLabel">Join Elimu Shop</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="pills-student-tab" data-bs-toggle="pill" data-bs-target="#pills-student" type="button" role="tab">Student</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="pills-instructor-tab" data-bs-toggle="pill" data-bs-target="#pills-instructor" type="button" role="tab">Instructor</button>
            </li>
          </ul>
          <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-student" role="tabpanel">
              <form>
                <div class="mb-3">
                  <label for="studentEmail" class="form-label">Email address</label>
                  <input type="email" class="form-control" id="studentEmail">
                </div>
                <div class="mb-3">
                  <label for="studentPassword" class="form-label">Password</label>
                  <input type="password" class="form-control" id="studentPassword">
                </div>
                <div class="d-grid">
                <a href="/dashboard" class="btn btn-primary">Sign In as Student</a>
                </div>
                <div class="text-center mt-3">
                  <p>Don't have an account? <a href="#" class="text-decoration-none">Sign up</a></p>
                </div>
              </form>
            </div>
            <div class="tab-pane fade" id="pills-instructor" role="tabpanel">
              <form>
                <div class="mb-3">
                  <label for="instructorEmail" class="form-label">Email address</label>
                  <input type="email" class="form-control" id="instructorEmail">
                </div>
                <div class="mb-3">
                  <label for="instructorPassword" class="form-label">Password</label>
                  <input type="password" class="form-control" id="instructorPassword">
                </div>
                <div class="d-grid">
                  <button type="submit" class="btn btn-success">Sign In as Instructor</button>
                </div>
                <div class="text-center mt-3">
                  <p>Want to become an instructor? <a href="#" class="text-decoration-none">Apply here</a></p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Scroll to top functionality
    const scrollToTopBtn = document.getElementById('scrollToTop');

    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        scrollToTopBtn.classList.add('show');
      } else {
        scrollToTopBtn.classList.remove('show');
      }
    });

    scrollToTopBtn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();

        const targetId = this.getAttribute('href');
        if (targetId === '#') return;

        const targetElement = document.querySelector(targetId);
        if (targetElement) {
          window.scrollTo({
            top: targetElement.offsetTop - 70,
            behavior: 'smooth'
          });
        }
      });
    });
  </script>
</body>
</html>
