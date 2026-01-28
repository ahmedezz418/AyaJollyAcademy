@extends(getTemplate().'.layouts.app')

@push('styles_top')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/default/vendors/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="/assets/default/vendors/owl-carousel2/owl.carousel.min.css">
@endpush

@section('content')

    @if(!empty($heroSectionData))

        @if(!empty($heroSectionData['has_lottie']) and $heroSectionData['has_lottie'] == "1")
            @push('scripts_bottom')
                <script src="/assets/default/vendors/lottie/lottie-player.js"></script>
            @endpush
        @endif

        <section class="slider-container  {{ ($heroSection == "2") ? 'slider-hero-section2' : '' }}" @if(empty($heroSectionData['is_video_background'])) style="background-image: url('{{ $heroSectionData['hero_background'] }}')" @endif>

            @if($heroSection == "1")
                @if(!empty($heroSectionData['is_video_background']))
                    <video playsinline autoplay muted loop id="homeHeroVideoBackground" class="img-cover">
                        <source src="{{ $heroSectionData['hero_background'] }}" type="video/mp4">
                    </video>
                @endif

                <div class="mask"></div>
            @endif

            <div class="container user-select-none">

                @if($heroSection == "2")
                    <div class="row slider-content align-items-center hero-section2 flex-column-reverse flex-md-row">
                        <div class="col-12 col-md-7 col-lg-6">
                            <h1 class="text-secondary font-weight-bold">{{ $heroSectionData['title'] }}</h1>
                            <p class="slide-hint text-gray mt-20">{!! nl2br($heroSectionData['description']) !!}</p>

                            <form action="/search" method="get" class="d-inline-flex mt-30 mt-lg-30 w-100">
                                <div class="form-group d-flex align-items-center m-0 slider-search p-10 bg-white w-100">
                                    <input type="text" name="search" class="form-control border-0 mr-lg-50" placeholder="{{ trans('home.slider_search_placeholder') }}"/>
                                    <button type="submit" class="btn btn-primary rounded-pill">{{ trans('home.find') }}</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 col-md-5 col-lg-6">
                            @if(!empty($heroSectionData['has_lottie']) and $heroSectionData['has_lottie'] == "1")
                                <lottie-player src="{{ $heroSectionData['hero_vector'] }}" background="transparent" speed="1" class="w-100" loop autoplay></lottie-player>
                            @else
                                <img src="{{ $heroSectionData['hero_vector'] }}" alt="{{ $heroSectionData['title'] }}" class="img-cover">
                            @endif
                        </div>
                    </div>
                @else
                    <div class="text-center slider-content">
                        <h1>{{ $heroSectionData['title'] }}</h1>
                        <div class="row h-100 align-items-center justify-content-center text-center">
                            <div class="col-12 col-md-9 col-lg-7">
                                <p class="mt-30 slide-hint">{!! nl2br($heroSectionData['description']) !!}</p>

                                <form action="/search" method="get" class="d-inline-flex mt-30 mt-lg-50 w-100">
                                    <div class="form-group d-flex align-items-center m-0 slider-search p-10 bg-white w-100">
                                        <input type="text" name="search" class="form-control border-0 mr-lg-50" placeholder="{{ trans('home.slider_search_placeholder') }}"/>
                                        <button type="submit" class="btn btn-primary rounded-pill">{{ trans('home.find') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif


    {{-- Statistics --}}
    @include('web.default.pages.includes.home_statistics')
{{-- Section 1: Why Choose Us - With English Content --}}
<section class="home-sections jolly-why-choose container" id="why-choose-section">
    <div class="text-center mb-60" data-aos="fade-up">
        <h2 class="section-title">
            <span class="text-warning">Learn</span> English with Confidence 
            <span class="highlight-star">🌟</span>
        </h2>
        <p class="section-hint">
            Online English Courses for Kids
        </p>
    </div>

    <div class="row justify-content-center mb-50">
        <div class="col-lg-8 text-center">
            <div class="mission-statement" data-aos="fade-up" data-aos-delay="100">
                <p class="lead-text">
                    We help children build strong reading, grammar, and speaking skills through interactive online lessons designed especially for young learners.
                </p>
                <div class="divider-line" data-aos="zoom-in" data-aos-delay="300">
                    <span class="line"></span>
                    <span class="icon">⸻</span>
                    <span class="line"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Why Choose Us Cards --}}
    <div class="row">
        @php
            $features = [
                [
                    'icon' => '👩‍🏫',
                    'title' => 'Certified & Experienced',
                    'description' => 'Certified and experienced English teacher',
                    'highlight' => true
                ],
                [
                    'icon' => '🎮',
                    'title' => 'Fun Learning',
                    'description' => 'Fun & structured lessons',
                    'highlight' => false
                ],
                [
                    'icon' => '👥',
                    'title' => 'Personal Attention',
                    'description' => 'Small groups & personal attention',
                    'highlight' => false
                ],
                [
                    'icon' => '🏠',
                    'title' => 'Learn from Home',
                    'description' => 'Online learning from home',
                    'highlight' => false
                ],
                [
                    'icon' => '🤝',
                    'title' => 'Trusted Choice',
                    'description' => 'Trusted by parents',
                    'highlight' => true
                ],
                [
                    'icon' => '📈',
                    'title' => 'Proven Results',
                    'description' => 'Measurable progress & tangible results',
                    'highlight' => false
                ]
            ];
        @endphp

        @foreach($features as $index => $feature)
            <div class="col-12 col-md-6 col-lg-4 mt-4">
                <div class="jolly-feature-card bg-white rounded-lg shadow-sm border border-light p-4 text-center h-100 position-relative overflow-hidden"
                     data-aos="fade-up"
                     data-aos-delay="{{ ($index % 3) * 100 + 200 }}"
                     @mouseenter="hoverCard({{ $index }})"
                     @mouseleave="leaveCard({{ $index }})">
                    
                    {{-- Feature Icon --}}
                    <div class="feature-icon-wrapper mb-3">
                        <div class="feature-icon-inner">
                            <span class="feature-icon-display display-4">{{ $feature['icon'] }}</span>
                        </div>
                    </div>
                    
                    {{-- Feature Title --}}
                    <h3 class="h4 font-weight-bold text-dark mb-2 {{ $feature['highlight'] ? 'highlight-text' : '' }}">
                        {{ $feature['title'] }}
                    </h3>
                    
                    {{-- Feature Description --}}
                    <p class="text-muted mb-0 feature-description">
                        {{ $feature['description'] }}
                    </p>
                    
                    {{-- Hover Effect --}}
                    <div class="feature-hover-effect"></div>
                    
                    {{-- Highlight Badge --}}
                    @if($feature['highlight'])
                        <div class="feature-badge">
                            <span class="badge badge-warning">Popular</span>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Statistics Section --}}
    <div class="text-center mt-50 pt-4">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="500">
            <div class="col-auto mr-4">
                <div class="jolly-stat-box" data-aos-delay="600">
                    <h3 class="text-primary font-weight-bold display-4 mb-0" 
                        data-count="1000"
                        id="stat-students">0</h3>
                    <p class="text-muted mb-0">Happy Students</p>
                </div>
            </div>
            <div class="col-auto mr-4">
                <div class="jolly-stat-box" data-aos-delay="700">
                    <h3 class="text-primary font-weight-bold display-4 mb-0" 
                        data-count="4.9"
                        id="stat-rating">0</h3>
                    <p class="text-muted mb-0">Parent Rating</p>
                </div>
            </div>
            <div class="col-auto">
                <div class="jolly-stat-box" data-aos-delay="800">
                    <h3 class="text-primary font-weight-bold display-4 mb-0" 
                        data-count="98"
                        id="stat-success">0</h3>
                    <p class="text-muted mb-0">Success Rate</p>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Button --}}
    <div class="text-center mt-50" data-aos="fade-up" data-aos-delay="900">
        <a href="#courses-section" class="btn btn-warning btn-lg px-5 py-3 cta-button">
            <i class="fas fa-play-circle mr-2"></i> Start Your Child's Journey Today!
        </a>
        <p class="text-muted mt-3">Free trial lesson available for new students</p>
    </div>
</section>

<style>
/* ========== UPDATED TYPOGRAPHY & LAYOUT ========== */

.jolly-why-choose {
    padding: 100px 0;
    background: linear-gradient(135deg, #f0f7ff 0%, #e6f0ff 100%);
    position: relative;
    overflow: hidden;
}

/* Main Title Styling */
.jolly-why-choose .section-title {
    font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
    font-size: 3.2rem;
    font-weight: 900;
    color: #004D40;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: -0.5px;
    line-height: 1.2;
}

.highlight-star {
    display: inline-block;
    animation: starTwinkle 2s ease-in-out infinite;
    margin-left: 10px;
}

@keyframes starTwinkle {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.1); }
}

/* Subtitle */
.jolly-why-choose .section-hint {
    font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
    font-size: 1.8rem;
    font-weight: 600;
    color: #3D9970;
    margin-bottom: 40px;
}

/* Mission Statement */
.mission-statement {
    background: rgba(255, 255, 255, 0.9);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 77, 64, 0.08);
    border-left: 4px solid #1f2f6b;
}

.lead-text {
    font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
    font-size: 1.3rem;
    font-weight: 500;
    color: #333;
    line-height: 1.8;
    margin-bottom: 20px;
}

.divider-line {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 20px 0;
}

.divider-line .line {
    flex: 1;
    height: 2px;
    background: linear-gradient(90deg, transparent, #1f2f6b, transparent);
}

.divider-line .icon {
    margin: 0 20px;
    color: #1f2f6b;
    font-size: 1.5rem;
}

/* Feature Cards Enhancement */
.jolly-feature-card {
    background: white;
    border-radius: 20px;
    padding: 35px 25px;
    border: 2px solid #e9ecef !important;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    height: 100%;
}

.jolly-feature-card:hover {
    transform: translateY(-10px);
    border-color: #1f2f6b !important;
    box-shadow: 0 20px 40px rgba(255, 153, 0, 0.15) !important;
}

.feature-icon-wrapper {
    width: 90px;
    height: 90px;
    margin: 0 auto 25px;
    position: relative;
}

.feature-icon-inner {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #1f2f6b, #6a5acd);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.jolly-feature-card:hover .feature-icon-inner {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 15px 30px rgba(255, 153, 0, 0.3);
}

.feature-icon-display {
    font-size: 2.8rem;
}

/* Card Text Styling */
.jolly-feature-card h3 {
    font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: #004D40;
    margin-bottom: 10px;
}

.highlight-text {
    color: #1f2f6b !important;
    position: relative;
}

.highlight-text::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 40px;
    height: 3px;
    background: #1f2f6b;
    border-radius: 2px;
}

.feature-description {
    font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
    font-size: 1.1rem;
    font-weight: 500;
    color: #666;
    line-height: 1.6;
}

/* Feature Badge */
.feature-badge {
    position: absolute;
    top: 15px;
    right: 15px;
}

.feature-badge .badge {
    font-size: 0.8rem;
    font-weight: 600;
    padding: 5px 10px;
    animation: badgePulse 2s infinite;
}

@keyframes badgePulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Statistics Box */
.jolly-stat-box {
    padding: 25px 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0, 77, 64, 0.1);
    transition: all 0.3s ease;
    min-width: 160px;
    border-top: 4px solid #1f2f6b;
}

.jolly-stat-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 77, 64, 0.15);
}

.jolly-stat-box h3 {
    font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
    font-size: 2.8rem;
    font-weight: 800;
    color: #004D40;
    background: linear-gradient(135deg, #004D40, #3D9970);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.jolly-stat-box p {
    font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* CTA Button */
.cta-button {
    background: linear-gradient(135deg, #1f2f6b, #6a5acd);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.2rem;
    padding: 15px 40px;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(255, 153, 0, 0.3);
}

.cta-button:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(255, 153, 0, 0.4);
    color: white;
    background: linear-gradient(135deg, #6a5acd, #1f2f6b);
}

/* Responsive Design */
@media (max-width: 768px) {
    .jolly-why-choose .section-title {
        font-size: 2.2rem;
    }
    
    .jolly-why-choose .section-hint {
        font-size: 1.4rem;
    }
    
    .lead-text {
        font-size: 1.1rem;
    }
    
    .jolly-feature-card {
        padding: 25px 20px;
    }
    
    .feature-icon-wrapper {
        width: 70px;
        height: 70px;
    }
    
    .feature-icon-display {
        font-size: 2.2rem;
    }
    
    .jolly-feature-card h3 {
        font-size: 1.3rem;
    }
    
    .jolly-stat-box {
        margin-bottom: 20px;
        min-width: 140px;
        padding: 20px;
    }
    
    .jolly-stat-box h3 {
        font-size: 2.2rem;
    }
    
    .cta-button {
        padding: 12px 30px;
        font-size: 1.1rem;
    }
}

@media (max-width: 576px) {
    .jolly-why-choose .section-title {
        font-size: 1.8rem;
    }
    
    .mission-statement {
        padding: 20px;
    }
    
    .divider-line .icon {
        margin: 0 10px;
    }
}
</style>

<script>
// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    if(typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    }
    
    // Animated counters
    const counters = [
        { element: document.getElementById('stat-students'), target: 1000, suffix: '+' },
        { element: document.getElementById('stat-rating'), target: 4.9, suffix: '/5', decimal: true },
        { element: document.getElementById('stat-success'), target: 98, suffix: '%' }
    ];
    
    counters.forEach(counter => {
        if(counter.element) {
            const observer = new IntersectionObserver((entries) => {
                if(entries[0].isIntersecting) {
                    animateCounter(counter);
                    observer.unobserve(counter.element);
                }
            }, { threshold: 0.5 });
            
            observer.observe(counter.element);
        }
    });
    
    function animateCounter(counter) {
        let current = 0;
        const increment = counter.target / 50;
        const duration = 2000;
        const steps = 50;
        const stepDuration = duration / steps;
        
        const timer = setInterval(() => {
            current += increment;
            if(current >= counter.target) {
                current = counter.target;
                clearInterval(timer);
            }
            
            counter.element.textContent = counter.decimal 
                ? current.toFixed(1) + counter.suffix
                : Math.floor(current) + counter.suffix;
        }, stepDuration);
    }
    
    // Card hover effect (if using Vue.js)
    if(typeof Vue !== 'undefined') {
        window.hoverCard = function(index) {
            const cards = document.querySelectorAll('.jolly-feature-card');
            if(cards[index]) {
                cards[index].style.transform = 'translateY(-10px)';
                cards[index].style.boxShadow = '0 20px 40px rgba(255, 153, 0, 0.2)';
            }
        };
        
        window.leaveCard = function(index) {
            const cards = document.querySelectorAll('.jolly-feature-card');
            if(cards[index]) {
                cards[index].style.transform = 'translateY(0)';
                cards[index].style.boxShadow = '0 10px 30px rgba(0, 77, 64, 0.1)';
            }
        };
    }
});
</script>
{{-- Section 2: Our Courses --}}
<section id="courses-section" class="home-sections jolly-courses" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);">
    <div class="container">
        {{-- Section Header --}}
        <div class="text-center mb-40" data-aos="fade-up">
    <h2 class="section-title" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 900; color: #004D40; font-size: 3.2rem; margin-bottom: 0.5rem;">
        Our <span style="color: #1f2f6b;">Courses</span>
    </h2>
    <p class="section-hint" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 1.4rem; font-weight: 600; color: #3D9970; line-height: 1.4; margin-bottom: 1.5rem;">
        Tailored English Learning Programs for Every Child
    </p>
    <div style="height: 20px;"></div> <!-- مساحة إضافية -->
</div>

        {{-- Courses Cards --}}
        <div class="row justify-content-center">
            @php
                $courses = [
                    [
                        'icon' => '🔹',
                        'title' => 'Jolly Phonics – Group Course',
                        'description' => 'A complete phonics program that helps children read, write, and pronounce English sounds correctly.',
                        'features' => ['Age: 5 - 14 years', 'Live online classes', 'Small group sessions', 'Interactive materials'],
                        'color' => '#004D40',
                        'badge' => 'Most Popular',
                        'highlight' => true
                    ],
                    [
                        'icon' => '🎯',
                        'title' => 'Private English Lessons',
                        'description' => 'One-to-one lessons tailored to your child\'s level and needs.',
                        'features' => ['Personalized learning plan', 'Full attention', 'Flexible schedule', 'Progress tracking'],
                        'color' => '#3D9970',
                        'badge' => 'Custom',
                        'highlight' => false
                    ],
                    [
                        'icon' => '💬',
                        'title' => 'Conversation Course',
                        'description' => 'Build confidence in speaking and listening through guided conversations and fun topics.',
                        'features' => ['Improve pronunciation & fluency', 'Real-life speaking practice', 'Fun discussion topics', 'Weekly challenges'],
                        'color' => '#1f2f6b',
                        'badge' => 'Interactive',
                        'highlight' => false
                    ]
                ];
            @endphp

            @foreach($courses as $index => $course)
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="course-card-wrapper">
                        <div class="course-card" 
                             style="border-top: 5px solid {{ $course['color'] }};"
                             data-course-index="{{ $index }}">
                            
                            {{-- Course Header --}}
                            <div class="course-header">
                                <div class="course-icon" style="background: {{ $course['color'] }}20;">
                                    <span class="icon-display">{{ $course['icon'] }}</span>
                                </div>
                                
                                @if($course['badge'])
                                    <div class="course-badge" style="background: {{ $course['color'] }};">
                                        {{ $course['badge'] }}
                                    </div>
                                @endif
                            </div>

                            {{-- Course Content --}}
                            <div class="course-content">
                                <h3 class="course-title" style="color: {{ $course['color'] }};">
                                    {{ $course['title'] }}
                                </h3>
                                
                                <p class="course-description">
                                    {{ $course['description'] }}
                                </p>

                                {{-- Features List --}}
                                <ul class="course-features">
                                    @foreach($course['features'] as $feature)
                                        <li>
                                            <span class="feature-check" style="color: {{ $course['color'] }};">✔</span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                {{-- Divider --}}
                                <div class="course-divider">
                                    <span class="divider-line"></span>
                                    <span class="divider-icon">⸻</span>
                                    <span class="divider-line"></span>
                                </div>

                                {{-- Course Stats --}}
                                <div class="course-stats">
                                    <div class="stat-item">
                                        <div class="stat-value" style="color: {{ $course['color'] }};">
                                            {{ $index == 0 ? '40+' : ($index == 1 ? '100+' : '60+') }}
                                        </div>
                                        <div class="stat-label">Lessons</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-value" style="color: {{ $course['color'] }};">
                                            {{ $index == 0 ? '12' : ($index == 1 ? '1' : '8') }}
                                        </div>
                                        <div class="stat-label">Weeks</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-value" style="color: {{ $course['color'] }};">
                                            {{ $index == 0 ? '4-6' : ($index == 1 ? '1' : '3-5') }}
                                        </div>
                                        <div class="stat-label">Students</div>
                                    </div>
                                </div>
                            </div>
{{-- CTA Button --}}
<div class="course-cta">
    <!-- زر Free Trial -->
    <a href="https://wa.me/96567708914?text=Hello! I'm interested in starting a free trial for your {{ $course['title'] }} course for my child." 
       target="_blank"
       class="btn-enroll" 
       style="background: {{ $course['color'] }}; display: flex; justify-content: center; align-items: center; gap: 10px; text-decoration: none; color: white; border: none; border-radius: 50px; padding: 15px 30px; font-size: 1.1rem; font-weight: 700; width: 100%; margin-bottom: 15px; cursor: pointer;">
        <span class="btn-text">Start Free Trial</span>
        <span class="btn-icon">→</span>
    </a>
    
    <!-- زر View Details -->
    <a href="https://ayajolly-english.com/classes" 
       target="_blank"
       class="btn-details"
       style="display: block; text-decoration: none; background: transparent; border: 2px solid #ddd; color: #666; border-radius: 50px; padding: 12px 25px; font-size: 1rem; font-weight: 600; width: 100%; cursor: pointer; text-align: center;">
        View Courses
    </a>
</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

      {{-- Course Comparison --}}
<div class="course-comparison mt-60" data-aos="fade-up">
    <div class="comparison-card">
        <h4 class="comparison-title">Not Sure Which Course is Right?</h4>
        <p class="comparison-text">Book a free consultation session with our education advisor</p>
        <a href="https://wa.me/96567708914?text=Hello! I'd like to book a free consultation session to discuss which English course is right for my child." 
           target="_blank"
           class="btn-consultation"
           style="display: inline-flex; align-items: center; text-decoration: none;">
            <i class="fas fa-calendar-check mr-2"></i>Book Free Consultation
        </a>
    </div>
</div>
    </div>
</section>

<style>
/* ========== COURSES SECTION STYLING ========== */
.jolly-courses {
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}
/* إصلاح قابلية النقر */
.btn-enroll, .btn-details {
    cursor: pointer !important;
    position: relative !important;
    z-index: 10 !important;
    pointer-events: auto !important;
}

/* منع أي عنصر من التغطية على الأزرار */
.course-cta {
    position: relative;
    z-index: 100;
}

/* إصلاح إذا كان هناك overlay يغطي الأزرار */
.course-card > *:not(.course-cta) {
    position: relative;
    z-index: 1;
}

.course-cta {
    position: relative;
    z-index: 1000;
}
/* Course Card Styling */
.course-card-wrapper {
    height: 100%;
    perspective: 1000px;
}

.course-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    padding: 30px;
    height: 100%;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.course-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

.course-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, transparent 0%, rgba(255, 255, 255, 0.1) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.course-card:hover::before {
    opacity: 1;
}

/* Course Header */
.course-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 25px;
}

.course-icon {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
}

.course-card:hover .course-icon {
    transform: scale(1.1) rotate(5deg);
}

.icon-display {
    font-size: 2.5rem;
}

.course-badge {
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Course Content */
.course-content {
    flex: 1;
}

.course-title {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 1.8rem;
    font-weight: 800;
    margin-bottom: 15px;
    line-height: 1.3;
}

.course-description {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 1.1rem;
    color: #666;
    line-height: 1.6;
    margin-bottom: 25px;
    font-weight: 500;
}

/* Features List */
.course-features {
    list-style: none;
    padding: 0;
    margin: 0 0 25px 0;
}

.course-features li {
    display: flex;
    align-items: flex-start;
    margin-bottom: 12px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.feature-check {
    font-size: 1.2rem;
    margin-right: 12px;
    flex-shrink: 0;
    margin-top: 2px;
    font-weight: bold;
}

.course-features li span:last-child {
    font-size: 1rem;
    font-weight: 500;
    color: #333;
    line-height: 1.5;
}

/* Course Divider */
.course-divider {
    display: flex;
    align-items: center;
    margin: 25px 0;
}

.divider-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, #ddd, transparent);
}

.divider-icon {
    margin: 0 15px;
    color: #ddd;
    font-size: 1.2rem;
}

/* Course Stats */
.course-stats {
    display: flex;
    justify-content: space-around;
    margin: 25px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 15px;
}

.stat-item {
    text-align: center;
}

.stat-value {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 5px;
}

.stat-label {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 0.9rem;
    color: #666;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* CTA Buttons */
.course-cta {
    margin-top: auto;
    padding-top: 25px;
    border-top: 1px solid #eee;
}

.btn-enroll {
    color: white;
    border: none;
    border-radius: 50px;
    padding: 15px 30px;
    font-size: 1.1rem;
    font-weight: 700;
    width: 100%;
    margin-bottom: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.btn-enroll:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.btn-details {
    background: transparent;
    border: 2px solid #ddd;
    color: #666;
    border-radius: 50px;
    padding: 12px 25px;
    font-size: 1rem;
    font-weight: 600;
    width: 100%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-details:hover {
    border-color: #004D40;
    color: #004D40;
    background: rgba(0, 77, 64, 0.05);
}

/* Course Comparison */
.course-comparison {
    background: linear-gradient(135deg, #004D40, #3D9970);
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.course-comparison::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: float 15s infinite linear;
}

@keyframes float {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.comparison-title {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
}

.comparison-text {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 25px;
    position: relative;
    z-index: 2;
    font-weight: 500;
}

.btn-consultation {
    background: #1f2f6b;
    color: white;
    border: none;
    border-radius: 50px;
    padding: 15px 35px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
    box-shadow: 0 5px 15px rgba(255, 153, 0, 0.3);
}

.btn-consultation:hover {
    background: #e69c13;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(255, 153, 0, 0.4);
}

/* Responsive Design */
@media (max-width: 992px) {
    .course-card {
        margin-bottom: 30px;
    }
}

@media (max-width: 768px) {
    .jolly-courses .section-title {
        font-size: 2.5rem !important;
    }
    
    .jolly-courses .section-hint {
        font-size: 1.4rem !important;
    }
    
    .course-title {
        font-size: 1.5rem;
    }
    
    .course-stats {
        padding: 15px;
    }
    
    .stat-value {
        font-size: 1.6rem;
    }
    
    .course-comparison {
        padding: 30px 20px;
    }
    
    .comparison-title {
        font-size: 1.6rem;
    }
}

@media (max-width: 576px) {
    .course-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .course-badge {
        align-self: flex-start;
    }
    
    .course-stats {
        flex-direction: column;
        gap: 15px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize course cards animation
    const courseCards = document.querySelectorAll('.course-card');
    
    courseCards.forEach((card, index) => {
        // Add hover effect
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px)';
            this.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.15)';
            
            // Animate icon
            const icon = this.querySelector('.course-icon');
            if(icon) {
                icon.style.transform = 'scale(1.1) rotate(5deg)';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.08)';
            
            // Reset icon
            const icon = this.querySelector('.course-icon');
            if(icon) {
                icon.style.transform = 'scale(1) rotate(0)';
            }
        });
// تعطيل دالة showCourseDetails لمنع ظهور الـ popup
function showCourseDetails(index) {
    // لا تفعل شيء - إلغاء الدالة
    return false;
}

// أو إزالة معالج الحدث تماماً
document.addEventListener('DOMContentLoaded', function() {
    const detailButtons = document.querySelectorAll('.btn-details');
    detailButtons.forEach(button => {
        // إزالة أي event listeners
        button.replaceWith(button.cloneNode(true));
    });
});
        // Add click effect for details button
        const detailsBtn = card.querySelector('.btn-details');
        if(detailsBtn) {
            detailsBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const courseIndex = card.getAttribute('data-course-index');
                showCourseDetails(parseInt(courseIndex));
            });
        }
    });
});

// Course enrollment function
function enrollCourse(courseName) {
    // Show enrollment modal or redirect
    const modalContent = `
        <div class="modal fade" id="enrollModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Enroll in: ${courseName}</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>You're about to start the free trial for <strong>${courseName}</strong>.</p>
                        <p>Our team will contact you within 24 hours to schedule your first session.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="confirmEnrollment('${courseName}')">Confirm Enrollment</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Add modal to page if not exists
    if(!document.getElementById('enrollModal')) {
        document.body.insertAdjacentHTML('beforeend', modalContent);
    }
    
    // Show modal
    $('#enrollModal').modal('show');
}

function confirmEnrollment(courseName) {
    alert(`Thank you for enrolling in ${courseName}! We'll contact you shortly.`);
    $('#enrollModal').modal('hide');
    
    // Here you would typically submit a form or make an API call
    // window.location.href = `/enroll?course=${encodeURIComponent(courseName)}`;
}

// Course details function
function showCourseDetails(courseIndex) {
    const courses = [
        {
            title: 'Jolly Phonics – Group Course',
            details: {
                duration: '12 weeks (40+ lessons)',
                schedule: 'Twice a week, 45 minutes per session',
                age: '5-14 years old',
                materials: 'Digital workbook, interactive games, progress reports',
                outcome: 'Master 42 English sounds, read simple books, write basic sentences'
            }
        },
        {
            title: 'Private English Lessons',
            details: {
                duration: 'Flexible (minimum 4 weeks)',
                schedule: 'Custom schedule based on availability',
                age: 'Any age',
                materials: 'Personalized curriculum, one-on-one attention, weekly feedback',
                outcome: 'Targeted improvement in specific areas, accelerated progress'
            }
        },
        {
            title: 'Conversation Course',
            details: {
                duration: '8 weeks (32 lessons)',
                schedule: 'Three times a week, 30 minutes per session',
                age: '7+ years old',
                materials: 'Conversation topics, vocabulary lists, pronunciation guides',
                outcome: 'Confident English speaking, improved fluency, better pronunciation'
            }
        }
    ];
    
    const course = courses[courseIndex];
    const modalContent = `
        <div class="course-details-modal">
            <h4>${course.title} - Full Details</h4>
            <div class="details-grid">
                <div class="detail-item">
                    <strong>Duration:</strong> ${course.details.duration}
                </div>
                <div class="detail-item">
                    <strong>Schedule:</strong> ${course.details.schedule}
                </div>
                <div class="detail-item">
                    <strong>Age Group:</strong> ${course.details.age}
                </div>
                <div class="detail-item">
                    <strong>Learning Materials:</strong> ${course.details.materials}
                </div>
                <div class="detail-item">
                    <strong>Expected Outcome:</strong> ${course.details.outcome}
                </div>
            </div>
            <button class="btn-enroll-modal" onclick="enrollCourse('${course.title}')">
                Enroll Now
            </button>
        </div>
    `;
    
    // You can implement a modal display here
    alert(`Course Details: ${course.title}\n\n` +
          `Duration: ${course.details.duration}\n` +
          `Schedule: ${course.details.schedule}\n` +
          `Age Group: ${course.details.age}\n` +
          `Materials: ${course.details.materials}\n` +
          `Outcome: ${course.details.outcome}`);
}

// Consultation booking
function bookConsultation() {
    // Redirect to consultation booking page
    window.location.href = '/consultation';
    // Or show a booking modal
}
</script>

    @foreach($homeSections as $homeSection)

        @if($homeSection->name == \App\Models\HomeSection::$featured_classes and !empty($featureWebinars) and !$featureWebinars->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="px-20 px-md-0">
                    <h2 class="section-title">{{ trans('home.featured_classes') }}</h2>
                    <p class="section-hint">{{ trans('home.featured_classes_hint') }}</p>
                </div>

                <div class="feature-slider-container position-relative d-flex justify-content-center mt-10">
                    <div class="swiper-container features-swiper-container pb-25">
                        <div class="swiper-wrapper py-10">
                            @foreach($featureWebinars as $feature)
                                <div class="swiper-slide">

                                    <a href="{{ $feature->webinar->getUrl() }}">
                                        <div class="feature-slider d-flex h-100" style="background-image: url('{{ $feature->webinar->getImage() }}')">
                                            <div class="mask"></div>
                                            <div class="p-5 p-md-25 feature-slider-card">
                                                <div class="d-flex flex-column feature-slider-body position-relative h-100">
                                                    @if($feature->webinar->bestTicket() < $feature->webinar->price)
                                                        <span class="badge badge-danger mb-2 ">{{ trans('public.offer',['off' => $feature->webinar->bestTicket(true)['percent']]) }}</span>
                                                    @endif
                                                    <a href="{{ $feature->webinar->getUrl() }}">
                                                        <h3 class="card-title mt-1">{{ $feature->webinar->title }}</h3>
                                                    </a>

                                                    <div class="user-inline-avatar mt-15 d-flex align-items-center">
                                                        <div class="avatar bg-gray200">
                                                            <img src="{{ $feature->webinar->teacher->getAvatar() }}" class="img-cover" alt="{{ $feature->webinar->teacher->full_naem }}">
                                                        </div>
                                                        <a href="{{ $feature->webinar->teacher->getProfileUrl() }}" target="_blank" class="user-name font-14 ml-5">{{ $feature->webinar->teacher->full_name }}</a>
                                                    </div>

                                                    <p class="mt-25 feature-desc text-gray">{{ $feature->description }}</p>

                                                    @include('web.default.includes.webinar.rate',['rate' => $feature->webinar->getRate()])

                                                    <div class="feature-footer mt-auto d-flex align-items-center justify-content-between">
                                                        <div class="d-flex justify-content-between">
                                                            <div class="d-flex align-items-center">
                                                                <i data-feather="clock" width="20" height="20" class="webinar-icon"></i>
                                                                <span class="duration ml-5 text-dark-blue font-14">{{ convertMinutesToHourAndMinute($feature->webinar->duration) }} {{ trans('home.hours') }}</span>
                                                            </div>

                                                            <div class="vertical-line mx-10"></div>

                                                            <div class="d-flex align-items-center">
                                                                <i data-feather="calendar" width="20" height="20" class="webinar-icon"></i>
                                                                <span class="date-published ml-5 text-dark-blue font-14">{{ dateTimeFormat(!empty($feature->webinar->start_date) ? $feature->webinar->start_date : $feature->webinar->created_at,'j M Y') }}</span>
                                                            </div>
                                                        </div>

                                                        <div class="feature-price-box">
                                                            @if(!empty($feature->webinar->price ) and $feature->webinar->price > 0)
                                                                @if($feature->webinar->bestTicket() < $feature->webinar->price)
                                                                    <span class="real">{{ handlePrice($feature->webinar->bestTicket(), true, true, false, null, true) }}</span>
                                                                @else
                                                                    {{ handlePrice($feature->webinar->price, true, true, false, null, true) }}
                                                                @endif
                                                            @else
                                                                {{ trans('public.free') }}
                                                            @endif


                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="swiper-pagination features-swiper-pagination"></div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$latest_bundles and !empty($latestBundles) and !$latestBundles->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="d-flex justify-content-between ">
                    <div>
                        <h2 class="section-title">{{ trans('update.latest_bundles') }}</h2>
                        <p class="section-hint">{{ trans('update.latest_bundles_hint') }}</p>
                    </div>

                    <a href="/classes?type[]=bundle" class="btn btn-border-white">{{ trans('home.view_all') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container latest-bundle-swiper px-12">
                        <div class="swiper-wrapper py-20">
                            @foreach($latestBundles as $latestBundle)
                                <div class="swiper-slide">
                                    @include('web.default.includes.webinar.grid-card',['webinar' => $latestBundle])
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination bundle-webinars-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Upcoming Course --}}
        @if($homeSection->name == \App\Models\HomeSection::$upcoming_courses and !empty($upcomingCourses) and !$upcomingCourses->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="d-flex justify-content-between ">
                    <div>
                        <h2 class="section-title">{{ trans('update.upcoming_courses') }}</h2>
                        <p class="section-hint">{{ trans('update.upcoming_courses_home_section_hint') }}</p>
                    </div>

                    <a href="/upcoming_courses?sort=newest" class="btn btn-border-white">{{ trans('home.view_all') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container upcoming-courses-swiper px-12">
                        <div class="swiper-wrapper py-20">
                            @foreach($upcomingCourses as $upcomingCourse)
                                <div class="swiper-slide">
                                    @include('web.default.includes.webinar.upcoming_course_grid_card',['upcomingCourse' => $upcomingCourse])
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination upcoming-courses-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$latest_classes and !empty($latestWebinars) and !$latestWebinars->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="d-flex justify-content-between ">
                    <div>
                        <h2 class="section-title">{{ trans('home.latest_classes') }}</h2>
                        <p class="section-hint">{{ trans('home.latest_webinars_hint') }}</p>
                    </div>

                    <a href="/classes?sort=newest" class="btn btn-border-white">{{ trans('home.view_all') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container latest-webinars-swiper px-12">
                        <div class="swiper-wrapper py-20">
                            @foreach($latestWebinars as $latestWebinar)
                                <div class="swiper-slide">
                                    @include('web.default.includes.webinar.grid-card',['webinar' => $latestWebinar])
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination latest-webinars-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$best_rates and !empty($bestRateWebinars) and !$bestRateWebinars->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('home.best_rates') }}</h2>
                        <p class="section-hint">{{ trans('home.best_rates_hint') }}</p>
                    </div>

                    <a href="/classes?sort=best_rates" class="btn btn-border-white">{{ trans('home.view_all') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container best-rates-webinars-swiper px-12">
                        <div class="swiper-wrapper py-20">
                            @foreach($bestRateWebinars as $bestRateWebinar)
                                <div class="swiper-slide">
                                    @include('web.default.includes.webinar.grid-card',['webinar' => $bestRateWebinar])
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination best-rates-webinars-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$trend_categories and !empty($trendCategories) and !$trendCategories->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <h2 class="section-title">{{ trans('home.trending_categories') }}</h2>
                <p class="section-hint">{{ trans('home.trending_categories_hint') }}</p>


                <div class="swiper-container trend-categories-swiper px-12 mt-40">
                    <div class="swiper-wrapper py-20">
                        @foreach($trendCategories as $trend)
                            <div class="swiper-slide">
                                <a href="{{ $trend->category->getUrl() }}">
                                    <div class="trending-card d-flex flex-column align-items-center w-100">
                                        <div class="trending-image d-flex align-items-center justify-content-center w-100" style="background-color: {{ $trend->color }}">
                                            <div class="icon mb-3">
                                                <img src="{{ $trend->getIcon() }}" width="10" class="img-cover" alt="{{ $trend->category->title }}">
                                            </div>
                                        </div>

                                        <div class="item-count px-10 px-lg-20 py-5 py-lg-10">{{ $trend->category->webinars_count }} {{ trans('product.course') }}</div>

                                        <h3>{{ $trend->category->title }}</h3>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                        
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <div class="swiper-pagination trend-categories-swiper-pagination"></div>
                </div>
            </section>
        @endif

        {{-- Ads Bannaer --}}
        @if($homeSection->name == \App\Models\HomeSection::$full_advertising_banner and !empty($advertisingBanners1) and count($advertisingBanners1))
            <div class="home-sections container">
                <div class="row">
                    @foreach($advertisingBanners1 as $banner1)
                        <div class="col-{{ $banner1->size }}">
                            <a href="{{ $banner1->link }}">
                                <img src="{{ $banner1->image }}" class="img-cover rounded-sm" alt="{{ $banner1->title }}">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ./ Ads Bannaer --}}

        @if($homeSection->name == \App\Models\HomeSection::$best_sellers and !empty($bestSaleWebinars) and !$bestSaleWebinars->isEmpty())
            <section class="home-sections container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('home.best_sellers') }}</h2>
                        <p class="section-hint">{{ trans('home.best_sellers_hint') }}</p>
                    </div>

                    <a href="/classes?sort=bestsellers" class="btn btn-border-white">{{ trans('home.view_all') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container best-sales-webinars-swiper px-12">
                        <div class="swiper-wrapper py-20">
                            @foreach($bestSaleWebinars as $bestSaleWebinar)
                                <div class="swiper-slide">
                                    @include('web.default.includes.webinar.grid-card',['webinar' => $bestSaleWebinar])
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination best-sales-webinars-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$discount_classes and !empty($hasDiscountWebinars) and !$hasDiscountWebinars->isEmpty())
            <section class="home-sections container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('home.discount_classes') }}</h2>
                        <p class="section-hint">{{ trans('home.discount_classes_hint') }}</p>
                    </div>

                    <a href="/classes?discount=on" class="btn btn-border-white">{{ trans('home.view_all') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container has-discount-webinars-swiper px-12">
                        <div class="swiper-wrapper py-20">
                            @foreach($hasDiscountWebinars as $hasDiscountWebinar)
                                <div class="swiper-slide">
                                    @include('web.default.includes.webinar.grid-card',['webinar' => $hasDiscountWebinar])
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination has-discount-webinars-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$free_classes and !empty($freeWebinars) and !$freeWebinars->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('home.free_classes') }}</h2>
                        <p class="section-hint">{{ trans('home.free_classes_hint') }}</p>
                    </div>

                    <a href="/classes?free=on" class="btn btn-border-white">{{ trans('home.view_all') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container free-webinars-swiper px-12">
                        <div class="swiper-wrapper py-20">

                            @foreach($freeWebinars as $freeWebinar)
                                <div class="swiper-slide">
                                    @include('web.default.includes.webinar.grid-card',['webinar' => $freeWebinar])
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination free-webinars-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$store_products and !empty($newProducts) and !$newProducts->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('update.store_products') }}</h2>
                        <p class="section-hint">{{ trans('update.store_products_hint') }}</p>
                    </div>

                    <a href="/products" class="btn btn-border-white">{{ trans('update.all_products') }}</a>
                </div>

                <div class="mt-10 position-relative">
                    <div class="swiper-container new-products-swiper px-12">
                        <div class="swiper-wrapper py-20">

                            @foreach($newProducts as $newProduct)
                                <div class="swiper-slide">
                                    @include('web.default.products.includes.card',['product' => $newProduct])
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination new-products-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$testimonials and !empty($testimonials) and !$testimonials->isEmpty())
            <div class="position-relative home-sections testimonials-container">

                <div id="parallax1" class="ltr">
                    <div data-depth="0.2" class="gradient-box left-gradient-box"></div>
                </div>

                <section class="container home-sections home-sections-swiper">
                    <div class="text-center">
                        <h2 class="section-title">{{ trans('home.testimonials') }}</h2>
                        <p class="section-hint">{{ trans('home.testimonials_hint') }}</p>
                    </div>

                    <div class="position-relative">
                        <div class="swiper-container testimonials-swiper px-12">
                            <div class="swiper-wrapper">

                                @foreach($testimonials as $testimonial)
                                    <div class="swiper-slide">
                                        <div class="testimonials-card position-relative py-15 py-lg-30 px-10 px-lg-20 rounded-sm shadow bg-white text-center">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="testimonials-user-avatar">
                                                    <img src="{{ $testimonial->user_avatar }}" alt="{{ $testimonial->user_name }}" class="img-cover rounded-circle">
                                                </div>
                                                <h4 class="font-16 font-weight-bold text-secondary mt-30">{{ $testimonial->user_name }}</h4>
                                                <span class="d-block font-14 text-gray">{{ $testimonial->user_bio }}</span>
                                                @include('web.default.includes.webinar.rate',['rate' => $testimonial->rate, 'dontShowRate' => true])
                                            </div>

                                            <p class="mt-25 text-gray font-14">{!! nl2br($testimonial->comment) !!}</p>

                                            <div class="bottom-gradient"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        <div class="d-flex justify-content-center">
                            <div class="swiper-pagination testimonials-swiper-pagination"></div>
                        </div>
                    </div>
                </section>

                <div id="parallax2" class="ltr">
                    <div data-depth="0.4" class="gradient-box right-gradient-box"></div>
                </div>

                <div id="parallax3" class="ltr">
                    <div data-depth="0.8" class="gradient-box bottom-gradient-box"></div>
                </div>
            </div>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$subscribes and !empty($subscribes) and !$subscribes->isEmpty())
            <div class="home-sections position-relative subscribes-container pe-none user-select-none">
                <div id="parallax4" class="ltr d-none d-md-block">
                    <div data-depth="0.2" class="gradient-box left-gradient-box"></div>
                </div>

                <section class="container home-sections home-sections-swiper">
                    <div class="text-center">
                        <h2 class="section-title">{{ trans('home.subscribe_now') }}</h2>
                        <p class="section-hint">{{ trans('home.subscribe_now_hint') }}</p>
                    </div>

                    <div class="position-relative mt-30">
                        <div class="swiper-container subscribes-swiper px-12">
                            <div class="swiper-wrapper py-20">

                                @foreach($subscribes as $subscribe)
                                    @php
                                        $subscribeSpecialOffer = $subscribe->activeSpecialOffer();
                                    @endphp

                                    <div class="swiper-slide">
                                        <div class="subscribe-plan position-relative bg-white d-flex flex-column align-items-center rounded-sm shadow pt-50 pb-20 px-20">
                                            @if($subscribe->is_popular)
                                                <span class="badge badge-primary badge-popular px-15 py-5">{{ trans('panel.popular') }}</span>
                                            @elseif(!empty($subscribeSpecialOffer))
                                                <span class="badge badge-danger badge-popular px-15 py-5">{{ trans('update.percent_off', ['percent' => $subscribeSpecialOffer->percent]) }}</span>
                                            @endif

                                            <div class="plan-icon">
                                                <img src="{{ $subscribe->icon }}" class="img-cover" alt="">
                                            </div>

                                            <h3 class="mt-20 font-30 text-secondary">{{ $subscribe->title }}</h3>
                                            <p class="font-weight-500 text-gray mt-10">{{ $subscribe->description }}</p>

                                            <div class="d-flex align-items-start mt-30">
                                                @if(!empty($subscribe->price) and $subscribe->price > 0)
                                                    @if(!empty($subscribeSpecialOffer))
                                                        <div class="d-flex align-items-end line-height-1">
                                                            <span class="font-36 text-primary">{{ handlePrice($subscribe->getPrice(), true, true, false, null, true) }}</span>
                                                            <span class="font-14 text-gray ml-5 text-decoration-line-through">{{ handlePrice($subscribe->price, true, true, false, null, true) }}</span>
                                                        </div>
                                                    @else
                                                        <span class="font-36 text-primary line-height-1">{{ handlePrice($subscribe->price, true, true, false, null, true) }}</span>
                                                    @endif
                                                @else
                                                    <span class="font-36 text-primary line-height-1">{{ trans('public.free') }}</span>
                                                @endif
                                            </div>

                                            <ul class="mt-20 plan-feature">
                                                <li class="mt-10">{{ $subscribe->days }} {{ trans('financial.days_of_subscription') }}</li>
                                                <li class="mt-10">
                                                    @if($subscribe->infinite_use)
                                                        {{ trans('update.unlimited') }}
                                                    @else
                                                        {{ $subscribe->usable_count }}
                                                    @endif
                                                    <span class="ml-5">{{ trans('update.subscribes') }}</span>
                                                </li>
                                            </ul>

                                            @if(auth()->check())
                                                <form action="/panel/financial/pay-subscribes" method="post" class="w-100">
                                                    {{ csrf_field() }}
                                                    <input name="amount" value="{{ $subscribe->price }}" type="hidden">
                                                    <input name="id" value="{{ $subscribe->id }}" type="hidden">

                                                    <div class="d-flex align-items-center mt-50 w-100">
                                                        <button type="submit" class="btn btn-primary {{ !empty($subscribe->has_installment) ? '' : 'btn-block' }}">{{ trans('update.purchase') }}</button>

                                                        @if(!empty($subscribe->has_installment))
                                                            <a href="/panel/financial/subscribes/{{ $subscribe->id }}/installments" class="btn btn-outline-primary flex-grow-1 ml-10">{{ trans('update.installments') }}</a>
                                                        @endif
                                                    </div>
                                                </form>
                                            @else
                                                <a href="/login" class="btn btn-primary btn-block mt-50">{{ trans('update.purchase') }}</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                        <div class="d-flex justify-content-center">
                            <div class="swiper-pagination subscribes-swiper-pagination"></div>
                        </div>

                    </div>
                </section>

                <div id="parallax5" class="ltr d-none d-md-block">
                    <div data-depth="0.4" class="gradient-box right-gradient-box"></div>
                </div>

                <div id="parallax6" class="ltr d-none d-md-block">
                    <div data-depth="0.6" class="gradient-box bottom-gradient-box"></div>
                </div>
            </div>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$find_instructors and !empty($findInstructorSection))
            <section class="home-sections home-sections-swiper container find-instructor-section position-relative">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6">
                        <div class="">
                            <h2 class="font-36 font-weight-bold text-dark">{{ $findInstructorSection['title'] ?? '' }}</h2>
                            <p class="font-16 font-weight-normal text-gray mt-10">{{ $findInstructorSection['description'] ?? '' }}</p>

                            <div class="mt-35 d-flex align-items-center">
                                @if(!empty($findInstructorSection['button1']) and !empty($findInstructorSection['button1']['title']) and !empty($findInstructorSection['button1']['link']))
                                    <a href="{{ $findInstructorSection['button1']['link'] }}" class="btn btn-primary mr-15">{{ $findInstructorSection['button1']['title'] }}</a>
                                @endif

                                @if(!empty($findInstructorSection['button2']) and !empty($findInstructorSection['button2']['title']) and !empty($findInstructorSection['button2']['link']))
                                    <a href="{{ $findInstructorSection['button2']['link'] }}" class="btn btn-outline-primary">{{ $findInstructorSection['button2']['title'] }}</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 mt-20 mt-lg-0">
                        <div class="position-relative ">
                            <img src="{{ $findInstructorSection['image'] }}" class="find-instructor-section-hero" alt="{{ $findInstructorSection['title'] }}">
                            <img src="/assets/default/img/home/circle-4.png" class="find-instructor-section-circle" alt="circle">
                            <img src="/assets/default/img/home/dot.png" class="find-instructor-section-dots" alt="dots">

                            <div class="example-instructor-card bg-white rounded-sm shadow-lg  p-5 p-md-15 d-flex align-items-center">
                                <div class="example-instructor-card-avatar">
                                    <img src="/assets/default/img/home/toutor_finder.svg" class="img-cover rounded-circle" alt="user name">
                                </div>

                                <div class="flex-grow-1 ml-15">
                                    <span class="font-14 font-weight-bold text-secondary d-block">{{ trans('update.looking_for_an_instructor') }}</span>
                                    <span class="text-gray font-12 font-weight-500">{{ trans('update.find_the_best_instructor_now') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$reward_program and !empty($rewardProgramSection))
            <section class="home-sections home-sections-swiper container reward-program-section position-relative">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6">
                        <div class="position-relative reward-program-section-hero-card">
                            <img src="{{ $rewardProgramSection['image'] }}" class="reward-program-section-hero" alt="{{ $rewardProgramSection['title'] }}">

                            <div class="example-reward-card bg-white rounded-sm shadow-lg p-5 p-md-15 d-flex align-items-center">
                                <div class="example-reward-card-medal">
                                    <img src="/assets/default/img/rewards/medal.png" class="img-cover rounded-circle" alt="medal">
                                </div>

                                <div class="flex-grow-1 ml-15">
                                    <span class="font-14 font-weight-bold text-secondary d-block">{{ trans('update.you_got_50_points') }}</span>
                                    <span class="text-gray font-12 font-weight-500">{{ trans('update.for_completing_the_course') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 mt-20 mt-lg-0">
                        <div class="">
                            <h2 class="font-36 font-weight-bold text-dark">{{ $rewardProgramSection['title'] ?? '' }}</h2>
                            <p class="font-16 font-weight-normal text-gray mt-10">{{ $rewardProgramSection['description'] ?? '' }}</p>

                            <div class="mt-35 d-flex align-items-center">
                                @if(!empty($rewardProgramSection['button1']) and !empty($rewardProgramSection['button1']['title']) and !empty($rewardProgramSection['button1']['link']))
                                    <a href="{{ $rewardProgramSection['button1']['link'] }}" class="btn btn-primary mr-15">{{ $rewardProgramSection['button1']['title'] }}</a>
                                @endif

                                @if(!empty($rewardProgramSection['button2']) and !empty($rewardProgramSection['button2']['title']) and !empty($rewardProgramSection['button2']['link']))
                                    <a href="{{ $rewardProgramSection['button2']['link'] }}" class="btn btn-outline-primary">{{ $rewardProgramSection['button2']['title'] }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$become_instructor and !empty($becomeInstructorSection))
            <section class="home-sections home-sections-swiper container find-instructor-section position-relative">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6">
                        <div class="">
                            <h2 class="font-36 font-weight-bold text-dark">{{ $becomeInstructorSection['title'] ?? '' }}</h2>
                            <p class="font-16 font-weight-normal text-gray mt-10">{{ $becomeInstructorSection['description'] ?? '' }}</p>

                            <div class="mt-35 d-flex align-items-center">
                                @if(!empty($becomeInstructorSection['button1']) and !empty($becomeInstructorSection['button1']['title']) and !empty($becomeInstructorSection['button1']['link']))
                                    <a href="{{ empty($authUser) ? '/login' : (($authUser->isUser()) ? $becomeInstructorSection['button1']['link'] : '/panel/financial/registration-packages') }}" class="btn btn-primary mr-15">{{ $becomeInstructorSection['button1']['title'] }}</a>
                                @endif

                                @if(!empty($becomeInstructorSection['button2']) and !empty($becomeInstructorSection['button2']['title']) and !empty($becomeInstructorSection['button2']['link']))
                                    <a href="{{ empty($authUser) ? '/login' : (($authUser->isUser()) ? $becomeInstructorSection['button2']['link'] : '/panel/financial/registration-packages') }}" class="btn btn-outline-primary">{{ $becomeInstructorSection['button2']['title'] }}</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 mt-20 mt-lg-0">
                        <div class="position-relative ">
                            <img src="{{ $becomeInstructorSection['image'] }}" class="find-instructor-section-hero" alt="{{ $becomeInstructorSection['title'] }}">
                            <img src="/assets/default/img/home/circle-4.png" class="find-instructor-section-circle" alt="circle">
                            <img src="/assets/default/img/home/dot.png" class="find-instructor-section-dots" alt="dots">

                            <div class="example-instructor-card bg-white rounded-sm shadow-lg border p-5 p-md-15 d-flex align-items-center">
                                <div class="example-instructor-card-avatar">
                                    <img src="/assets/default/img/home/become_instructor.svg" class="img-cover rounded-circle" alt="user name">
                                </div>

                                <div class="flex-grow-1 ml-15">
                                    <span class="font-14 font-weight-bold text-secondary d-block">{{ trans('update.become_an_instructor') }}</span>
                                    <span class="text-gray font-12 font-weight-500">{{ trans('update.become_instructor_tagline') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$forum_section and !empty($forumSection))
            <section class="home-sections home-sections-swiper container find-instructor-section position-relative">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6 mt-20 mt-lg-0">
                        <div class="position-relative ">
                            <img src="{{ $forumSection['image'] }}" class="find-instructor-section-hero" alt="{{ $forumSection['title'] }}">
                            <img src="/assets/default/img/home/circle-4.png" class="find-instructor-section-circle" alt="circle">
                            <img src="/assets/default/img/home/dot.png" class="find-instructor-section-dots" alt="dots">
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="">
                            <h2 class="font-36 font-weight-bold text-dark">{{ $forumSection['title'] ?? '' }}</h2>
                            <p class="font-16 font-weight-normal text-gray mt-10">{{ $forumSection['description'] ?? '' }}</p>

                            <div class="mt-35 d-flex align-items-center">
                                @if(!empty($forumSection['button1']) and !empty($forumSection['button1']['title']) and !empty($forumSection['button1']['link']))
                                    <a href="{{ $forumSection['button1']['link'] }}" class="btn btn-primary mr-15">{{ $forumSection['button1']['title'] }}</a>
                                @endif

                                @if(!empty($forumSection['button2']) and !empty($forumSection['button2']['title']) and !empty($forumSection['button2']['link']))
                                    <a href="{{ $forumSection['button2']['link'] }}" class="btn btn-outline-primary">{{ $forumSection['button2']['title'] }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$video_or_image_section and !empty($boxVideoOrImage))
            <section class="home-sections home-sections-swiper position-relative">
                <div class="home-video-mask"></div>
                <div class="container home-video-container d-flex flex-column align-items-center justify-content-center position-relative" style="background-image: url('{{ $boxVideoOrImage['background'] ?? '' }}')">
                    <a href="{{ $boxVideoOrImage['link'] ?? '' }}" class="home-video-play-button d-flex align-items-center justify-content-center position-relative">
                        <i data-feather="play" width="36" height="36" class=""></i>
                    </a>

                    <div class="mt-50 pt-10 text-center">
                        <h2 class="home-video-title">{{ $boxVideoOrImage['title'] ?? '' }}</h2>
                        <p class="home-video-hint mt-10">{{ $boxVideoOrImage['description'] ?? '' }}</p>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$instructors and !empty($instructors) and !$instructors->isEmpty())
            <section class="home-sections container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('home.instructors') }}</h2>
                        <p class="section-hint">{{ trans('home.instructors_hint') }}</p>
                    </div>

                    <a href="/instructors" class="btn btn-border-white">{{ trans('home.all_instructors') }}</a>
                </div>

                <div class="position-relative mt-20 ltr">
                    <div class="owl-carousel customers-testimonials instructors-swiper-container">

                        @foreach($instructors as $instructor)
                            <div class="item">
                                <div class="shadow-effect">
                                    <div class="instructors-card d-flex flex-column align-items-center justify-content-center">
                                        <div class="instructors-card-avatar">
                                            <img src="{{ $instructor->getAvatar(108) }}" alt="{{ $instructor->full_name }}" class="rounded-circle img-cover">
                                        </div>
                                        <div class="instructors-card-info mt-10 text-center">
                                            <a href="{{ $instructor->getProfileUrl() }}" target="_blank">
                                                <h3 class="font-16 font-weight-bold text-dark-blue">{{ $instructor->full_name }}</h3>
                                            </a>

                                            <p class="font-14 text-gray mt-5">{{ $instructor->bio }}</p>
                                            <div class="stars-card d-flex align-items-center justify-content-center mt-10">
                                                @php
                                                    $i = 5;
                                                @endphp
                                                @while(--$i >= 5 - $instructor->rates())
                                                    <i data-feather="star" width="20" height="20" class="active"></i>
                                                @endwhile
                                                @while($i-- >= 0)
                                                    <i data-feather="star" width="20" height="20" class=""></i>
                                                @endwhile
                                            </div>

                                            @if(!empty($instructor->hasMeeting()))
                                                <a href="{{ $instructor->getProfileUrl() }}?tab=appointments" class="btn btn-primary btn-sm rounded-pill mt-15">{{ trans('home.reserve_a_live_class') }}</a>
                                            @else
                                                <a href="{{ $instructor->getProfileUrl() }}" class="btn btn-primary btn-sm rounded-pill mt-15">{{ trans('public.profile') }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </section>
        @endif

        {{-- Ads Bannaer --}}
        @if($homeSection->name == \App\Models\HomeSection::$half_advertising_banner and !empty($advertisingBanners2) and count($advertisingBanners2))
            <div class="home-sections container">
                <div class="row">
                    @foreach($advertisingBanners2 as $banner2)
                        <div class="col-{{ $banner2->size }}">
                            <a href="{{ $banner2->link }}">
                                <img src="{{ $banner2->image }}" class="img-cover rounded-sm" alt="{{ $banner2->title }}">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        {{-- ./ Ads Bannaer --}}

        @if($homeSection->name == \App\Models\HomeSection::$organizations and !empty($organizations) and !$organizations->isEmpty())
            <section class="home-sections home-sections-swiper container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('home.organizations') }}</h2>
                        <p class="section-hint">{{ trans('home.organizations_hint') }}</p>
                    </div>

                    <a href="/organizations" class="btn btn-border-white">{{ trans('home.all_organizations') }}</a>
                </div>

                <div class="position-relative mt-20">
                    <div class="swiper-container organization-swiper-container px-12">
                        <div class="swiper-wrapper py-20">

                            @foreach($organizations as $organization)
                                <div class="swiper-slide">
                                    <div class="home-organizations-card d-flex flex-column align-items-center justify-content-center">
                                        <div class="home-organizations-avatar">
                                            <img src="{{ $organization->getAvatar(120) }}" class="img-cover rounded-circle" alt="{{ $organization->full_name }}">
                                        </div>
                                        <a href="{{ $organization->getProfileUrl() }}" class="mt-25 d-flex flex-column align-items-center justify-content-center">
                                            <h3 class="home-organizations-title">{{ $organization->full_name }}</h3>
                                            <p class="home-organizations-desc mt-10">{{ $organization->bio }}</p>
                                            <span class="home-organizations-badge badge mt-15">{{ $organization->webinars_count }} {{ trans('panel.classes') }}</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <div class="swiper-pagination organization-swiper-pagination"></div>
                    </div>
                </div>
            </section>
        @endif

        @if($homeSection->name == \App\Models\HomeSection::$blog and !empty($blog) and !$blog->isEmpty())
            <section class="home-sections container">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="section-title">{{ trans('home.blog') }}</h2>
                        <p class="section-hint">{{ trans('home.blog_hint') }}</p>
                    </div>

                    <a href="/blog" class="btn btn-border-white">{{ trans('home.all_blog') }}</a>
                </div>

                <div class="row mt-35">

                    @foreach($blog as $post)
                        <div class="col-12 col-md-4 col-lg-4 mt-20 mt-lg-0">
                            @include('web.default.blog.grid-list',['post' =>$post])
                        </div>
                    @endforeach

                </div>
            </section>
        @endif

    @endforeach
@endsection

@push('scripts_bottom')
    <script src="/assets/default/vendors/swiper/swiper-bundle.min.js"></script>
    <script src="/assets/default/vendors/owl-carousel2/owl.carousel.min.js"></script>
    <script src="/assets/default/vendors/parallax/parallax.min.js"></script>
    <script src="/assets/default/js/parts/home.min.js"></script>
@endpush
