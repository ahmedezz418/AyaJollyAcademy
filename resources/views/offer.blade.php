<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jolly English Online - English Courses for Kids 5-10 Years</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary-orange: #FF9900;
            --emerald-green: #3D9970;
            --dark-green: #004D40;
            --bright-red: #E60000;
            --light-orange: #FFE5CC;
            --light-green: #E6F4EA;
            --pure-white: #FFFFFF;
            --dark-text: #222222;
            --light-gray: #F8F9FA;
            --medium-gray: #E9ECEF;
            --gradient-bg: linear-gradient(135deg, #3D9970 0%, #004D40 100%);
            --orange-gradient: linear-gradient(135deg, #FF9900 0%, #FF6600 100%);
            --shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 25px 50px rgba(0, 0, 0, 0.12);
            --radius: 20px;
            --radius-small: 12px;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: var(--dark-text);
            background: var(--pure-white);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            line-height: 1.3;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Hero Section */
        .hero {
            background: var(--gradient-bg);
            color: var(--pure-white);
            padding: 60px 20px 80px;
            border-radius: 0 0 50px 50px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="white" opacity="0.1"/><circle cx="60" cy="40" r="3" fill="white" opacity="0.1"/><circle cx="80" cy="70" r="2" fill="white" opacity="0.1"/><circle cx="30" cy="80" r="3" fill="white" opacity="0.1"/></svg>');
            background-size: 150px;
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .badge {
            display: inline-block;
            background: var(--orange-gradient);
            color: white;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 25px;
            letter-spacing: 0.5px;
            box-shadow: 0 5px 15px rgba(255, 153, 0, 0.3);
            animation: pulse 2s infinite;
            text-transform: uppercase;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 5px 15px rgba(255, 153, 0, 0.3); }
            50% { transform: scale(1.03); box-shadow: 0 8px 25px rgba(255, 153, 0, 0.4); }
            100% { transform: scale(1); box-shadow: 0 5px 15px rgba(255, 153, 0, 0.3); }
        }
        
        h1 {
            font-size: 3.2rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .highlight {
            color: var(--primary-orange);
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .hero-subtitle {
            font-size: 1.4rem;
            margin-bottom: 35px;
            opacity: 0.95;
            font-weight: 400;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Timer Section */
        .timer-container {
            background: var(--pure-white);
            color: var(--dark-text);
            padding: 30px;
            border-radius: var(--radius);
            margin: 40px auto;
            max-width: 700px;
            box-shadow: var(--shadow);
            text-align: center;
            border: 3px solid var(--primary-orange);
        }
        
        .timer-title {
            color: var(--bright-red);
            font-weight: 800;
            font-size: 1.3rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .timer {
            display: flex;
            justify-content: center;
            gap: 20px;
            font-family: 'Montserrat', monospace;
        }
        
        .timer-box {
            background: var(--dark-green);
            color: white;
            padding: 20px 15px;
            border-radius: var(--radius-small);
            min-width: 90px;
            box-shadow: 0 8px 20px rgba(0, 77, 64, 0.2);
        }
        
        .timer-number {
            font-size: 3rem;
            font-weight: 900;
            line-height: 1;
        }
        
        .timer-label {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Key Info */
        .key-info {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin: 35px 0;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.15);
            padding: 15px 25px;
            border-radius: var(--radius-small);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .info-icon {
            font-size: 1.5rem;
        }
        
        /* CTA Buttons */
        .cta-buttons {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin: 40px auto;
            max-width: 550px;
        }
        
        .btn {
            display: block;
            padding: 22px;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.2rem;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
        }
        
        .btn-primary {
            background: var(--orange-gradient);
            color: white;
            box-shadow: 0 8px 25px rgba(255, 153, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 153, 0, 0.4);
        }
        
        .btn-primary:after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
        }
        
        .btn-primary:hover:after {
            left: 100%;
        }
        
        .btn-whatsapp {
            background: #25D366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.3);
        }
        
        .btn-whatsapp:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(37, 211, 102, 0.4);
            background: #1da851;
        }
        
        /* Features Grid */
        .section-padding {
            padding: 100px 20px;
        }
        
        .section-title {
            text-align: center;
            color: var(--dark-green);
            font-size: 2.8rem;
            margin-bottom: 60px;
            position: relative;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 5px;
            background: var(--primary-orange);
            border-radius: 5px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: all 0.4s ease;
            border-top: 5px solid var(--primary-orange);
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-hover);
        }
        
        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 25px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 90px;
            background: var(--light-green);
            border-radius: 50%;
            color: var(--emerald-green);
        }
        
        .feature-title {
            color: var(--dark-green);
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        /* Statistics Section */
        .stats-section {
            background: var(--light-gray);
            padding: 80px 20px;
            margin: 40px 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }
        
        .stat-item {
            padding: 30px;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 900;
            color: var(--primary-orange);
            margin-bottom: 10px;
            font-family: 'Montserrat', sans-serif;
        }
        
        /* How It Works */
        .how-it-works {
            background: var(--light-green);
            padding: 100px 20px;
            border-radius: 50px;
            margin: 60px 0;
        }
        
        .steps {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
            margin-top: 60px;
        }
        
        .step {
            flex: 1;
            min-width: 280px;
            text-align: center;
            padding: 40px 30px;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            position: relative;
        }
        
        .step-number {
            width: 70px;
            height: 70px;
            background: var(--orange-gradient);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 900;
            margin: 0 auto 25px;
            box-shadow: 0 8px 20px rgba(255, 153, 0, 0.3);
        }
        
        /* Guarantee Section */
        .guarantee {
            background: linear-gradient(135deg, #FFE5CC 0%, #FFF4EB 100%);
            padding: 80px 20px;
            text-align: center;
            border-radius: var(--radius);
            margin: 60px 0;
            border: 3px dashed var(--primary-orange);
        }
        
        .guarantee-icon {
            font-size: 5rem;
            margin-bottom: 25px;
            color: var(--primary-orange);
        }
        
        /* Testimonials */
        .testimonials {
            padding: 100px 20px;
            background: var(--light-gray);
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .testimonial-card {
            background: white;
            padding: 40px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            position: relative;
        }
        
        .testimonial-card:before {
            content: '"';
            font-size: 5rem;
            color: var(--emerald-green);
            position: absolute;
            top: -15px;
            left: 25px;
            opacity: 0.2;
            font-family: serif;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }
        
        /* Courses Section */
        .courses {
            padding: 100px 20px;
        }
        
        .course-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            margin-top: 50px;
        }
        
        .course-card {
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.4s ease;
        }
        
        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        
        .course-header {
            padding: 30px;
            color: white;
            text-align: center;
        }
        
        .course-1 .course-header {
            background: var(--orange-gradient);
        }
        
        .course-2 .course-header {
            background: var(--gradient-bg);
        }
        
        .course-3 .course-header {
            background: linear-gradient(135deg, #E60000 0%, #CC0000 100%);
        }
        
        .course-body {
            padding: 35px 30px;
        }
        
        .course-features {
            list-style: none;
            margin: 25px 0;
        }
        
        .course-features li {
            padding: 10px 0;
            border-bottom: 1px solid var(--medium-gray);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        /* Enrollment Form */
        .enrollment-section {
            background: var(--gradient-bg);
            color: white;
            padding: 100px 20px;
            border-radius: 50px 50px 0 0;
            margin-top: 60px;
        }
        
        .enrollment-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            color: var(--dark-text);
            padding: 50px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-hover);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark-green);
        }
        
        .form-control {
            width: 100%;
            padding: 18px 20px;
            border: 2px solid var(--medium-gray);
            border-radius: var(--radius-small);
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.2);
        }
        
        /* Payment Options */
        .payment-options {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin: 30px 0;
        }
        
        .payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 15px 25px;
            border-radius: var(--radius-small);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        /* FAQ */
        .faq {
            padding: 100px 20px;
            background: var(--light-gray);
        }
        
        .faq-item {
            background: white;
            margin-bottom: 15px;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .faq-question {
            padding: 25px 30px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--light-green);
            color: var(--dark-green);
        }
        
        /* Final CTA */
        .final-cta {
            background: var(--orange-gradient);
            color: white;
            padding: 100px 20px;
            text-align: center;
        }
        
        /* Floating Button */
        .floating-whatsapp {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #25D366;
            color: white;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.4);
            z-index: 1000;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .floating-whatsapp:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(37, 211, 102, 0.5);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            h1 {
                font-size: 2.7rem;
            }
            
            .section-title {
                font-size: 2.4rem;
            }
            
            .timer-box {
                min-width: 80px;
                padding: 18px 12px;
            }
            
            .timer-number {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2.3rem;
            }
            
            .hero {
                padding: 50px 20px 70px;
            }
            
            .section-padding, .courses, .testimonials, .faq {
                padding: 70px 20px;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .timer {
                gap: 10px;
            }
            
            .timer-box {
                min-width: 70px;
                padding: 15px 10px;
            }
            
            .timer-number {
                font-size: 2.2rem;
            }
            
            .btn {
                padding: 20px;
                font-size: 1.1rem;
            }
            
            .key-info {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .info-item {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .enrollment-container {
                padding: 35px 25px;
            }
        }
        
        @media (max-width: 576px) {
            h1 {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .timer {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .timer-box {
                min-width: 65px;
                padding: 12px 8px;
            }
            
            .timer-number {
                font-size: 2rem;
            }
            
            .badge {
                padding: 10px 20px;
                font-size: 0.85rem;
            }
            
            .feature-card, .step, .testimonial-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-pattern"></div>
        <div class="container">
            <div class="hero-content">
                <div class="badge">
                    <i class="fas fa-bolt"></i> Limited Time Special Offer
                </div>
                <h1>
                    <span class="highlight">🌟 English Courses for Kids</span><br>
                    Jolly Phonics & Conversation Programs
                </h1>
                <p class="hero-subtitle">
                    We help children build strong English skills through a clear curriculum, 
                    trained teachers, and continuous follow-up. Watch your child gain confidence 
                    in reading, writing, and speaking English!
                </p>
                
                <!-- Timer -->
                <div class="timer-container">
                    <div class="timer-title">
                        <i class="fas fa-clock"></i> Offer Ends In:
                    </div>
                    <div class="timer" id="countdown">
                        <div class="timer-box">
                            <div class="timer-number" id="days">02</div>
                            <div class="timer-label">Days</div>
                        </div>
                        <div class="timer-box">
                            <div class="timer-number" id="hours">12</div>
                            <div class="timer-label">Hours</div>
                        </div>
                        <div class="timer-box">
                            <div class="timer-number" id="minutes">45</div>
                            <div class="timer-label">Minutes</div>
                        </div>
                        <div class="timer-box">
                            <div class="timer-number" id="seconds">30</div>
                            <div class="timer-label">Seconds</div>
                        </div>
                    </div>
                    <p style="margin-top: 20px; font-weight: 600; color: var(--bright-red);">
                        <i class="fas fa-exclamation-circle"></i> 50% Discount Available Only for First 20 Registrations!
                    </p>
                </div>
                
                <!-- Key Info -->
                <div class="key-info">
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-bullseye"></i></div>
                        <div><strong>Ages: 5–10 Years</strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-laptop-house"></i></div>
                        <div><strong>100% Online Classes</strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-user-graduate"></i></div>
                        <div><strong>Supervised by Miss Aya</strong></div>
                    </div>
                </div>
                
                <!-- CTA Buttons -->
                <div class="cta-buttons">
                    <a href="#enrollment-form" class="btn btn-primary">
                        <i class="fas fa-rocket"></i> GET 50% DISCOUNT - ENROLL NOW
                    </a>
                    <a href="https://wa.me/96567708914" class="btn btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> CHAT ON WHATSAPP FOR FREE CONSULTATION
                    </a>
                </div>
                
                <p style="margin-top: 20px; opacity: 0.9;">
                    <i class="fas fa-shield-alt"></i> Secure Payment • 30-Day Money-Back Guarantee • Certified Teachers
                </p>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" data-count="1000">0</div>
                    <h3>Happy Students</h3>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="4.9">0</div>
                    <h3>Parent Rating (out of 5)</h3>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="98">0</div>
                    <h3>Success Rate</h3>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="500">0</div>
                    <h3>Classes Completed</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title">Why Choose Jolly English Academy?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3 class="feature-title">Structured & Proven Curriculum</h3>
                    <p>Internationally recognized Jolly Phonics curriculum with proven teaching methodology that guarantees results.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="feature-title">Small Groups & Private Classes</h3>
                    <p>Maximum 6 students per group for personalized attention, or opt for one-on-one private lessons.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3 class="feature-title">Trained & Supervised Teachers</h3>
                    <p>Certified English teachers with specialized training in Jolly Phonics, under direct supervision of Miss Aya.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Real Progress Tracking</h3>
                    <p>Weekly progress reports and regular assessments to show your child's improvement in reading and speaking.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="feature-title">Learn From Home Comfort</h3>
                    <p>Interactive online classes from the comfort of your home, with recorded sessions available for review.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <h3 class="feature-title">Fun & Interactive Learning</h3>
                    <p>Engaging games, songs, and activities that make learning English enjoyable for young children.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="courses">
        <div class="container">
            <h2 class="section-title">Our English Programs</h2>
            <p style="text-align: center; max-width: 800px; margin: 0 auto 50px; font-size: 1.2rem;">
                Choose the perfect program for your child's needs. All courses include interactive materials, 
                weekly progress reports, and access to our learning platform.
            </p>
            
            <div class="course-cards">
                <div class="course-card course-1">
                    <div class="course-header">
                        <h3 style="font-size: 1.8rem; margin-bottom: 10px;">Jolly Phonics Program</h3>
                        <p style="opacity: 0.9;">Complete Reading & Writing Foundation</p>
                    </div>
                    <div class="course-body">
                        <p>A complete phonics program that teaches children to read, write, and pronounce English sounds correctly using the internationally recognized Jolly Phonics method.</p>
                        <ul class="course-features">
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Ages: 5-14 years</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Live online classes</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> 42 sounds & letter formations</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Blending & segmenting skills</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> 24 sessions (3 months)</li>
                        </ul>
                        <div style="text-align: center; margin-top: 30px;">
                            <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-orange);">$199 <span style="font-size: 1rem; color: var(--dark-text); text-decoration: line-through;">$398</span></div>
                            <p style="color: var(--bright-red); font-weight: 700;">50% OFF - Limited Time</p>
                        </div>
                        <a href="#enrollment-form" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                            <i class="fas fa-shopping-cart"></i> ENROLL NOW WITH 50% OFF
                        </a>
                    </div>
                </div>
                
                <div class="course-card course-2">
                    <div class="course-header">
                        <h3 style="font-size: 1.8rem; margin-bottom: 10px;">Conversation Program</h3>
                        <p style="opacity: 0.9;">Speaking & Confidence Building</p>
                    </div>
                    <div class="course-body">
                        <p>Build confidence in speaking and listening through guided conversations, fun topics, and practical vocabulary that children can use in real-life situations.</p>
                        <ul class="course-features">
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Ages: 6-12 years</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Improve pronunciation & fluency</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Real-life speaking practice</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Vocabulary building</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> 20 sessions (2.5 months)</li>
                        </ul>
                        <div style="text-align: center; margin-top: 30px;">
                            <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-orange);">$179 <span style="font-size: 1rem; color: var(--dark-text); text-decoration: line-through;">$358</span></div>
                            <p style="color: var(--bright-red); font-weight: 700;">50% OFF - Limited Time</p>
                        </div>
                        <a href="#enrollment-form" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                            <i class="fas fa-shopping-cart"></i> ENROLL NOW WITH 50% OFF
                        </a>
                    </div>
                </div>
                
                <div class="course-card course-3">
                    <div class="course-header">
                        <h3 style="font-size: 1.8rem; margin-bottom: 10px;">Combo Package</h3>
                        <p style="opacity: 0.9;">Best Value - Both Programs</p>
                    </div>
                    <div class="course-body">
                        <p>The complete English learning solution! Get both Jolly Phonics and Conversation programs for maximum progress in reading, writing, and speaking skills.</p>
                        <ul class="course-features">
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Both programs combined</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Save 60% compared to separate</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Comprehensive English mastery</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> Priority teacher access</li>
                            <li><i class="fas fa-check-circle" style="color: var(--emerald-green);"></i> 44 sessions (5.5 months)</li>
                        </ul>
                        <div style="text-align: center; margin-top: 30px;">
                            <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-orange);">$299 <span style="font-size: 1rem; color: var(--dark-text); text-decoration: line-through;">$756</span></div>
                            <p style="color: var(--bright-red); font-weight: 700;">60% OFF - Most Popular</p>
                        </div>
                        <a href="#enrollment-form" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                            <i class="fas fa-crown"></i> GET BEST VALUE - SAVE 60%
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title" style="color: var(--dark-green);">How It Works - Simple 3-Step Process</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3 style="font-size: 1.6rem; margin-bottom: 20px; color: var(--dark-green);">Free Level Assessment</h3>
                    <p>We conduct a friendly, no-pressure assessment to determine your child's current English level and learning needs.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3 style="font-size: 1.6rem; margin-bottom: 20px; color: var(--dark-green);">Start Classes</h3>
                    <p>Begin interactive online classes with a certified teacher. First trial lesson is completely free with no obligation.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3 style="font-size: 1.6rem; margin-bottom: 20px; color: var(--dark-green);">Track Progress</h3>
                    <p>Receive weekly progress reports, parent-teacher meetings, and continuous support throughout the learning journey.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <h2 class="section-title">What Parents Say About Us</h2>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "My daughter went from struggling with basic English sounds to reading full sentences in just 2 months! The Jolly Phonics program is amazing."
                    </div>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--emerald-green); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">S.A</div>
                        <div>
                            <strong>Sarah Ahmed</strong>
                            <div style="color: var(--primary-orange);">Mother of Laila (6 years)</div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The small group classes make such a difference. My son gets personal attention but also learns from his peers. His confidence has skyrocketed!"
                    </div>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--primary-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">M.K</div>
                        <div>
                            <strong>Mohammed Khalid</strong>
                            <div style="color: var(--primary-orange);">Father of Omar (7 years)</div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "Miss Aya's supervision gives me confidence that my child is learning from qualified teachers. The weekly progress reports are so detailed and helpful."
                    </div>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--dark-green); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">N.R</div>
                        <div>
                            <strong>Noura Rahman</strong>
                            <div style="color: var(--primary-orange);">Mother of twins (5 years)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Payment Options -->
    <section style="padding: 60px 20px; text-align: center;">
        <div class="container">
            <h2 style="color: var(--dark-green); font-size: 2.2rem; margin-bottom: 30px;">Secure & Flexible Payment Options</h2>
            <div class="payment-options">
                <div class="payment-option">
                    <i class="fab fa-cc-visa" style="color: #1A1F71; font-size: 1.8rem;"></i>
                    <span>Visa</span>
                </div>
                <div class="payment-option">
                    <i class="fab fa-cc-mastercard" style="color: #EB001B; font-size: 1.8rem;"></i>
                    <span>Mastercard</span>
                </div>
                <div class="payment-option">
                    <i class="fab fa-cc-amex" style="color: #2E77BC; font-size: 1.8rem;"></i>
                    <span>American Express</span>
                </div>
                <div class="payment-option">
                    <i class="fab fa-apple-pay" style="color: #000; font-size: 1.8rem;"></i>
                    <span>Apple Pay</span>
                </div>
                <div class="payment-option">
                    <i class="fas fa-university" style="color: var(--emerald-green); font-size: 1.8rem;"></i>
                    <span>Bank Transfer</span>
                </div>
            </div>
            <p style="margin-top: 30px; color: var(--dark-text);">
                <i class="fas fa-lock" style="color: var(--emerald-green);"></i> All payments are 100% secure and encrypted. Your financial information is never stored on our servers.
            </p>
        </div>
    </section>

    <!-- Enrollment Form -->
    <section id="enrollment-form" class="enrollment-section">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.8rem; margin-bottom: 50px; color: white;">Course Registration</h2>
            
            <div class="enrollment-container">
                <form action="https://docs.google.com/forms/d/e/1FAIpQLSc7D1rMXyTFWgyDu4-5r6vlFSXnTnFtKDxm8RROQ58Z8-hE7A/formResponse" method="POST" target="_blank" id="enrollmentForm">
                    <div style="text-align: center; margin-bottom: 30px;">
                        <p style="color: var(--dark-text); font-size: 1.1rem;">Please fill in the form below to register your child.</p>
                        <p style="color: var(--dark-text); font-size: 1.1rem;">Group and level placement will be confirmed by the teacher based on your child’s age and level.</p>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Child’s Full Name *</label>
                        <input type="text" class="form-control" name="entry.1065046570" required placeholder="Enter your child’s full name">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Child’s Age *</label>
                        <input type="text" class="form-control" name="entry.839337160" required placeholder="Example: 5 / 6 / 7">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Parent’s Phone Number (WhatsApp) *</label>
                        <input type="tel" class="form-control" name="entry.1166974658" required placeholder="Example: +20…">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Parent’s Email Address *</label>
                        <input type="email" class="form-control" name="entry.1045781291" required placeholder="Enter your email address">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Has your child studied phonics before?</label>
                        <div style="display: flex; gap: 20px; margin-top: 10px;">
                             <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="entry.1304552993" value="Yes" required style="width: 20px; height: 20px;">
                                <span style="font-size: 1rem;">Yes</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="entry.1304552993" value="No" required style="width: 20px; height: 20px;">
                                <span style="font-size: 1rem;">No</span>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 30px; font-size: 1.3rem; padding: 22px;">
                        Submit Registration
                    </button>
                    
                    <p style="text-align: center; margin-top: 20px; color: var(--dark-text);">
                        <i class="fas fa-shield-alt" style="color: var(--emerald-green);"></i> Your information is 100% secure. We will contact you within 24 hours.
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What technology do we need for the online classes?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 25px 30px; display: none;">
                        <p>You only need a computer, tablet, or smartphone with a stable internet connection. We use Zoom for live classes and provide access to our learning platform with all materials. No special equipment is required.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What if my child misses a class?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 25px 30px; display: none;">
                        <p>All classes are recorded and available for students to watch later. Additionally, we provide summary notes and practice materials for any missed sessions.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How are the teachers selected and trained?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 25px 30px; display: none;">
                        <p>All teachers are certified English instructors with specialized training in Jolly Phonics methodology. They undergo continuous training and are supervised directly by Miss Aya to ensure teaching quality.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Can I get a refund if I'm not satisfied?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer" style="padding: 25px 30px; display: none;">
                        <p>Yes! We offer a 30-day money-back guarantee. If you're not satisfied with your child's progress within the first 30 days, we'll provide a full refund with no questions asked.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="final-cta">
        <div class="container">
            <h2 style="font-size: 2.8rem; margin-bottom: 20px;">Give Your Child the Gift of English Confidence</h2>
            <p style="font-size: 1.3rem; max-width: 800px; margin: 0 auto 40px; opacity: 0.95;">
                Don't let this opportunity pass. Join hundreds of satisfied parents who have seen remarkable improvements in their children's English skills.
            </p>
            <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                <a href="#enrollment-form" class="btn" style="background: white; color: var(--primary-orange);">
                    <i class="fas fa-calendar-check"></i> ENROLL NOW - 50% OFF
                </a>
                <a href="https://wa.me/96567708914" class="btn" style="background: var(--dark-green); color: white;">
                    <i class="fab fa-whatsapp"></i> CHAT FOR FREE CONSULTATION
                </a>
            </div>
        </div>
    </section>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/96567708914" class="floating-whatsapp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- JavaScript -->
    <script>
        // Timer Countdown
        function updateCountdown() {
            const now = new Date();
            const target = new Date();
            target.setDate(now.getDate() + 2); // 2 days from now
            target.setHours(23, 59, 59, 999);

            const diff = target - now;

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = days.toString().padStart(2, '0');
            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
            
            // If time is up, show expired message
            if (diff < 0) {
                clearInterval(timerInterval);
                document.querySelector('.timer-title').innerHTML = '<i class="fas fa-times-circle"></i> Offer Expired';
                document.querySelector('.timer').innerHTML = '<div style="color: var(--bright-red); font-weight: 700; font-size: 1.5rem;">OFFER HAS ENDED</div>';
            }
        }

        const timerInterval = setInterval(updateCountdown, 1000);
        updateCountdown();

        // Animated Counter for Statistics
        function animateCounter(element, target, duration) {
            let start = 0;
            const increment = target / (duration / 16);
            const timer = setInterval(() => {
                start += increment;
                if (element.dataset.count === "4.9") {
                    element.textContent = start.toFixed(1);
                } else {
                    element.textContent = Math.floor(start);
                }
                
                if (start >= target) {
                    if (element.dataset.count === "4.9") {
                        element.textContent = target.toFixed(1);
                    } else {
                        element.textContent = target + (element.dataset.count === "98" ? "%" : "");
                    }
                    clearInterval(timer);
                }
            }, 16);
        }

        // Start counters when section is in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumbers = document.querySelectorAll('.stat-number');
                    statNumbers.forEach(stat => {
                        const target = parseFloat(stat.dataset.count);
                        animateCounter(stat, target, 2000);
                    });
                    
                    // Animate feature cards
                    document.querySelectorAll('.feature-card, .step, .course-card').forEach((el, index) => {
                        setTimeout(() => {
                            el.style.opacity = '1';
                            el.style.transform = 'translateY(0)';
                        }, index * 100);
                    });
                }
            });
        }, { threshold: 0.1 });

        observer.observe(document.querySelector('.stats-section'));
        
        // Set initial state for animation
        document.querySelectorAll('.feature-card, .step, .course-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
        });

        // FAQ Accordion
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                const icon = question.querySelector('i');
                
                if (answer.style.display === 'block') {
                    answer.style.display = 'none';
                    icon.className = 'fas fa-chevron-down';
                } else {
                    // Close other open FAQs
                    document.querySelectorAll('.faq-answer').forEach(ans => {
                        ans.style.display = 'none';
                    });
                    document.querySelectorAll('.faq-question i').forEach(icn => {
                        icn.className = 'fas fa-chevron-down';
                    });
                    
                    answer.style.display = 'block';
                    icon.className = 'fas fa-chevron-up';
                }
            });
        });

        // Form Submission Feedback
        document.getElementById('enrollmentForm').addEventListener('submit', function(e) {
            // Let the form submit to Google Forms
            // Show a thank you message
            setTimeout(() => {
                alert('Thank you for registering 🌸\nWe will contact you on WhatsApp shortly to confirm group placement and payment details.');
            }, 1000);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>