<?php
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Management System – Student Project Demo by Cherinet Habtamu</title>
    <meta name="description" content="Portfolio demo of a laptop gate-check system built by Cherinet Habtamu for Haramaya University campus gates. Not an official university website.">
    <meta name="author" content="Cherinet Habtamu">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" integrity="sha384-l4UPAMHGzl7zwogLW4nOwaU2XTk6oiM1jhCRQstZEndoIiA2I5bg6fST3wzBSRBD" crossorigin="anonymous">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <!-- Demo notice + navigation, pinned to the top together -->
    <div class="fixed-top">
        <?php include __DIR__ . '/demo_notice.php'; ?>
        <nav class="navbar navbar-dark" style="background: rgba(44, 62, 80, 0.95); backdrop-filter: blur(10px);">
            <div class="container">
                <a class="navbar-brand" href="home.php">
                    <i class="bi bi-pc-display-horizontal me-2"></i>
                    <strong>PC Management System</strong>
                </a>
                <a class="btn btn-outline-light btn-sm" href="login.php">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Try the demo
                </a>
            </div>
        </nav>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">PC Management System</h1>
                <p class="hero-subtitle">Laptop gate checks for Haramaya University campuses</p>
                <p class="lead mb-4">A student project that replaces paper laptop checks at campus gates: security officers register and verify student laptops on entry and exit, across every campus branch.</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a class="btn btn-primary btn-lg" href="login.php">Try the demo</a>
                    <a class="btn btn-outline-light btn-lg" href="https://cherinet.me" rel="author">About the developer</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions Section -->
    <section class="quick-actions" style="background: black;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4 fw-bold text-white mb-3">Quick Actions</h2>
                <p class="lead text-white text-muted">Manage your computer inventory efficiently</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="action-card fade-in-up">
                        <div class="action-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h3 class="action-title">Add New Record</h3>
                        <p class="action-description">
                            Register new computer assignments for students with detailed specifications and contact information.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="action-card fade-in-up">
                        <div class="action-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h3 class="action-title">Search Records</h3>
                        <p class="action-description">
                            Quickly find student records by name, ID number, or computer serial number with advanced search.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="action-card fade-in-up">
                        <div class="action-icon">
                            <i class="bi bi-printer"></i>
                        </div>
                        <h3 class="action-title">Generate Reports</h3>
                        <p class="action-description">
                            Print comprehensive reports of computer assignments for administrative and archival purposes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" id="studentsCount">2000+</div>
                        <div class="stat-label">Students Served</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" id="computersCount">1250+</div>
                        <div class="stat-label">Computers Managed</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" id="departmentsCount">45+</div>
                        <div class="stat-label">Departments</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number" id="yearsCount"><?php echo $current_year; ?></div>
                        <div class="stat-label">Current Year</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section style="padding: 80px 0; background:black;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4 fw-bold text-white mb-3">System Features</h2>
                <p class="lead text-white">Comprehensive computer management solution</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon">
                            <i class="bi bi-database-check"></i>
                        </div>
                        <h4>Secure Database</h4>
                        <p>All records stored securely with backup and recovery systems</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon">
                            <i class="bi bi-search-heart"></i>
                        </div>
                        <h4>Advanced Search</h4>
                        <p>Quickly find any record with intelligent search functionality(multiple search at same time to save time)</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </div>
                        <h4>Report Generation</h4>
                        <p>Generate and print comprehensive reports in various formats</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Data Security</h4>
                        <p>Enterprise-level security to protect sensitive information</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h3 class="text-gradient">PC Management System</h3>
                    <p>A laptop gate-check system built as a student project for Haramaya University's campus gates.</p>
                    <p><small>Portfolio demo &middot; not operated by or affiliated with Haramaya University</small></p>
                </div>

                <div class="footer-contact">
                    <h4>About this demo</h4>
                    <p><i class="bi bi-person-fill"></i> <span>Built by <a class="link-light" href="https://cherinet.me" rel="author">Cherinet Habtamu</a></span></p>
                    <p><i class="bi bi-github"></i> <a class="link-light" href="https://github.com/meke16/LaptopManagement">Source code on GitHub</a></p>
                    <p><i class="bi bi-code-slash"></i> PHP, SQLite, jQuery, Bootstrap</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Cherinet Habtamu &middot; PC Management System (portfolio demo)</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <script>
        // Scroll animations
        function checkScroll() {
            const elements = document.querySelectorAll('.fade-in-up');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                if (elementTop < windowHeight - 100) {
                    element.classList.add('visible');
                }
            });
        }

        // Counter animation
        function animateCounter(element, target, duration = 2000) {
            let start = 0;
            const increment = target / (duration / 16);
            const timer = setInterval(() => {
                start += increment;
                if (start >= target) {
                    element.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(start) + '+';
                }
            }, 16);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Check scroll position on load
            checkScroll();
            
            // Add scroll event listener
            window.addEventListener('scroll', checkScroll);
            
            // Animate counters when they come into view
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        const finalValue = parseInt(target.getAttribute('data-target'));
                        animateCounter(target, finalValue);
                        observer.unobserve(target);
                    }
                });
            }, { threshold: 0.5 });

            // Observe counter elements
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const currentText = counter.textContent;
                const targetValue = parseInt(currentText);
                counter.setAttribute('data-target', targetValue);
                counter.textContent = '0';
                observer.observe(counter);
            });

            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(44, 62, 80, 0.98)';
            } else {
                navbar.style.background = 'rgba(44, 62, 80, 0.95)';
            }
        });
    </script>
</body>
</html>