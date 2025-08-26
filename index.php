<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Tech Summit 2025</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #1a73e8;
            --secondary: #0f4c97;
            --accent: #ff6b00;
            --light: #f8f9fa;
            --dark: #202124;
            --gray: #5f6368;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            scroll-behavior: smooth;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: var(--accent);
        }

        .hamburger {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('images/hero.jpg') no-repeat center center/cover;
            color: white;
            text-align: center;
            padding: 100px 20px;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        .btn {
            display: inline-block;
            background-color: var(--accent);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn:hover {
            background-color: #e55f00;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* About Section */
        .section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .section-title p {
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
        }

        .about-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .about-text {
            flex: 1;
            min-width: 300px;
            padding-right: 30px;
        }

        .about-image {
            flex: 1;
            min-width: 300px;
        }

        .about-image img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Speakers Section */
        .speakers {
            background-color: #f1f5f9;
        }

        .speakers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .speaker-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .speaker-card:hover {
            transform: translateY(-10px);
        }

        .speaker-image {
            height: 100vh;
            overflow: hidden;
        }

        .speaker-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .speaker-card:hover .speaker-image img {
            transform: scale(1.1);
        }

        .speaker-info {
            padding: 20px;
            text-align: center;
        }

        .speaker-info h3 {
            margin-bottom: 5px;
            color: var(--secondary);
        }

        .speaker-info p {
            color: var(--gray);
            font-style: italic;
        }

        /* Schedule Section */
        .schedule-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .tab-btn {
            padding: 10px 20px;
            background: #e8eaf6;
            border: none;
            cursor: pointer;
            font-weight: 600;
            color: var(--gray);
            transition: all 0.3s;
        }

        .tab-btn:first-child {
            border-radius: 5px 0 0 5px;
        }

        .tab-btn:last-child {
            border-radius: 0 5px 5px 0;
        }

        .tab-btn.active {
            background: var(--primary);
            color: white;
        }

        .schedule-content {
            display: none;
        }

        .schedule-content.active {
            display: block;
        }

        .schedule-item {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }

        .time {
            background: var(--primary);
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin-right: 20px;
            min-width: 100px;
            text-align: center;
            font-weight: 600;
        }

        /* Registration Form */
        .registration {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }

        .registration .section-title h2 {
            color: white;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--dark);
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }

        .form-btn:hover {
            background: #e55f00;
        }

        /* Contact Section */
        .contact {
            padding: 80px 0;
            background-color: var(--light);
        }

        .contact-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .contact-info {
            flex: 1;
            min-width: 300px;
            padding-right: 30px;
        }

        .contact-info h3 {
            margin-bottom: 20px;
            color: var(--secondary);
        }

        .contact-info p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .contact-info i {
            margin-right: 10px;
            color: var(--primary);
        }

        .contact-form {
            flex: 1;
            min-width: 300px;
        }
        
        /* Form status message */
        .form-status {
            padding: 10px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
            display: none;
        }
        
        .form-status.success {
            background-color: #d4edda;
            color: #155724;
            display: block;
        }
        
        .form-status.error {
            background-color: #f8d7da;
            color: #721c24;
            display: block;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 50px 0 20px;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .footer-section {
            flex: 1;
            min-width: 250px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--accent);
        }

        .footer-section p, .footer-section a {
            color: #bdc1c6;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: var(--accent);
        }

        .social-icons a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.5rem;
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #3c4043;
            color: #bdc1c6;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .hamburger {
                display: block;
            }

            nav ul {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background: var(--secondary);
                flex-direction: column;
                padding: 20px;
            }

            nav ul.show {
                display: flex;
            }

            nav ul li {
                margin: 10px 0;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .about-content {
                flex-direction: column;
            }

            .about-text {
                padding-right: 0;
                margin-bottom: 30px;
            }
            
            .contact-content {
                flex-direction: column;
            }
            
            .contact-info {
                padding-right: 0;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-microchip"></i>
                TechSummit'25
            </div>
            <nav>
                <div class="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#speakers">Speakers</a></li>
                    <li><a href="#schedule">Schedule</a></li>
                    <li><a href="#register">Register</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Global Tech Summit 2025</h1>
            <p>Join the world's leading tech experts for three days of innovation, networking, and inspiration. Explore the future of technology and its impact on our world.</p>
            <a href="#register" class="btn">Register Now</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="section about" id="about">
        <div class="container">
            <div class="section-title">
                <h2>About The Summit</h2>
                <p>An exclusive gathering of technology leaders, innovators, and visionaries from around the globe</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <p>The Global Tech Summit brings together the brightest minds in technology to discuss the most pressing issues and exciting opportunities in our industry. This year's theme is <b>"Technology for a Sustainable Future".</b></p>
                    <p>Over three days, you'll have the opportunity to attend keynote presentations, interactive workshops, and networking events with professionals from around the world.</p>
                    <p>Our goal is to foster collaboration, inspire innovation, and create meaningful connections that will drive the technology industry forward.</p>
                    <a href="#speakers" class="btn" style="margin-top: 20px;">View Speakers</a>
                </div>
                <div class="about-image">
                    <img src="images/AI.jpg" alt="Tech conference">
                </div>
            </div>
        </div>
    </section>

    <!-- Speakers Section -->
    <section class="section speakers" id="speakers">
        <div class="container">
            <div class="section-title">
                <h2>Featured Speakers</h2>
                <p>Learn from industry leaders and visionaries at the forefront of technological innovation</p>
            </div>
            <div class="speakers-grid">
                <div class="speaker-card">
                    <div class="speaker-image">
                        <img src="images/prof1.jpg" alt="Speaker">
                    </div>
                    <div class="speaker-info">
                        <h3>Michael Chen</h3>
                        <p>Chief AI Officer, TechNova</p>
                    </div>
                </div>
                <div class="speaker-card">
                    <div class="speaker-image">
                        <img src="images/prof4.jpg" alt="Speaker">
                    </div>
                    <div class="speaker-info">
                        <h3>Sarah Johnson</h3>
                        <p>Head of research, Quantum Computing</p>
                    </div>
                </div>
                <div class="speaker-card">
                    <div class="speaker-image">
                        <img src="images/prof2.jpg" alt="Speaker">
                    </div>
                    <div class="speaker-info">
                        <h3>David Muller</h3>
                        <p>CTO, FutureVision Labs</p>
                    </div>
                </div>
                <div class="speaker-card">
                    <div class="speaker-image">
                        <img src="images/prof3.jpg" alt="Speaker">
                    </div>
                    <div class="speaker-info">
                        <h3>Alexis Rodriguez</h3>
                        <p>VP of Engineering, Cloudscope</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section class="section schedule" id="schedule">
        <div class="container">
            <div class="section-title">
                <h2>Event Schedule</h2>
                <p>Three days of inspiring talks, workshops, and networking opportunities</p>
                <p><b>NB:</b> All activities are carried out in the same venue, at the same time for these three days </p>
            </div>
            <div class="schedule-tabs">
                <button class="tab-btn active">Day 1</button>
                <button class="tab-btn">Day 2</button>
                <button class="tab-btn">Day 3</button>
            </div>
            <div class="schedule-content active">
                <div class="schedule-item">
                    <div class="time">9:00 AM</div>
                    <div class="event">
                        <h3>Registration & Welcome Coffee</h3>
                        <p>By Sarah Johnson, Main Hall</p>
                    </div>
                </div>
                <div class="schedule-item">
                    <div class="time">10:00 AM</div>
                    <div class="event">
                        <h3>Opening Keynote: The Future of Tech</h3>
                        <p>By David Muller, Grand Ballroom</p>
                    </div>
                </div>
                <div class="schedule-item">
                    <div class="time">12:00 PM</div>
                    <div class="event">
                        <h3>Lunch & Networking</h3>
                        <p>By Alexis Rodriguez, Dining Hall</p>
                    </div>
                </div>
                <div class="schedule-item">
                    <div class="time">2:00 PM</div>
                    <div class="event">
                        <h3>AI Workshop: Building Ethical Systems</h3>
                        <p>By Michael Chen, Workshop Room A</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Registration Section -->
    <section class="section registration" id="register">
        <div class="container">
            <div class="section-title">
                <h2>Register Now</h2>
                <h4>Secure your spot at the premier tech event of the year</h4>
            </div>
            <div class="form-container">
                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="company">Company</label>
                        <input type="text" id="company" name="company" required>
                    </div>
                    <div class="form-group">
                        <label for="ticket-type">Ticket Type</label>
                        <select id="ticket-type" name="ticket-type" required>
                            <option value="">Select ticket type</option>
                            <option value="standard">Standard Pass</option>
                            <option value="vip">VIP Pass</option>
                            <option value="student">Student Pass</option>
                        </select>
                    </div>
                    <button type="submit" class="form-btn">Complete Registration</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contact Us</h2>
                <p>Get in touch with us for any questions or inquiries</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    <p><i class="fas fa-map-marker-alt"></i> quatre etage, Bonaberi, Cameroon</p>
                    <p><i class="fas fa-phone"></i> (+237) 653042552</p>
                    <p><i class="fas fa-envelope"></i> info@techsummit.com</p>
                    <div class="social-icons" style="margin-top: 20px;">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Send Us a Message</h3>
                    <!-- Formspree form - replace with your actual Formspree endpoint -->
                    <form id="contact-form" action="https://formspree.io/f/mldwrynl" method="POST">
                        <div id="form-status" class="form-status"></div>
                        <div class="form-group">
                            <label for="contact-name">Your Name</label>
                            <input type="text" id="contact-name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Your Email</label>
                            <input type="email" id="contact-email" name="_replyto" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="4" required></textarea>
                        </div>
                        <!-- Formspree bot prevention -->
                        <input type="text" name="_gotcha" style="display:none">
                        <button type="submit" class="form-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Tech Summit</h3>
                    <p>The Global Tech Summit is an annual gathering of technology professionals, innovators, and thought leaders from around the world.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="#home">Home</a>
                    <a href="#about">About</a>
                    <a href="#speakers">Speakers</a>
                    <a href="#schedule">Schedule</a>
                    <a href="#register">Register</a>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> quatre etage, Bonaberi, Cameroon</p>
                    <p><i class="fas fa-phone"></i> (+237) 653042552</p>
                    <p><i class="fas fa-envelope"></i> info@techsummit.com</p>
                </div>
                <div class="footer-section">
                    <h3>Connect With Us</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Global Tech Summit. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.hamburger').addEventListener('click', function() {
            document.querySelector('nav ul').classList.toggle('show');
        });

        // Close mobile menu when a link is clicked
        document.querySelectorAll('nav ul li a').forEach(link => {
            link.addEventListener('click', () => {
                document.querySelector('nav ul').classList.remove('show');
            });
        });

        // Schedule tabs
        const tabBtns = document.querySelectorAll('.tab-btn');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons and content
                tabBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                // Note: In a real implementation, you would show the corresponding content
            });
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80, // Adjust for header height
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Formspree form handling
        const form = document.getElementById('contact-form');
        const formStatus = document.getElementById('form-status');
        
        if (form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                
                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Sending...';
                submitBtn.disabled = true;
                
                // Submit the form using Fetch API
                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (response.ok) {
                        // Success message
                        formStatus.textContent = 'Thanks for your message! We will get back to you soon.';
                        formStatus.className = 'form-status success';
                        form.reset();
                    } else {
                        throw new Error('Form submission failed');
                    }
                })
                .catch(error => {
                    // Error message
                    formStatus.textContent = 'Oops! There was a problem sending your message. Please try again.';
                    formStatus.className = 'form-status error';
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                    
                    // Scroll to form status message
                    formStatus.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });
            });
        }
    </script>
</body>
</html>