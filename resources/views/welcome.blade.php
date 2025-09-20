<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HireUps - HR Management Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .logo-placeholder {
            width: 32px;
            height: 32px;
            background: linear-gradient(45deg, #2563eb, #3b82f6);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .hero {
            background: linear-gradient(rgba(37, 99, 235, 0.9), rgba(59, 130, 246, 0.85)), url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&h=800&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .testimonial-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .cta-section {
            background: linear-gradient(to right, #2563eb, #3b82f6);
        }
        
        .footer {
            background: #1e293b;
        }
        
        .nav-link {
            position: relative;
        }
        
        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #2563eb;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover:after {
            width: 100%;
        }
        
        .mobile-menu {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <div class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}" alt="HireUps" class="h-12 height: 32px;">
                    <span class="ml-2 text-xl font-semibold text-white">HireUps</span>
            </div>
                <h1 class="text-gray-800 font-semibold ml-2 text-xl">HireUps</h1>
            </div>
            
            <div class="hidden md:flex space-x-8">
                <a href="#" class="nav-link text-gray-600 hover:text-blue-500">Home</a>
                <a href="#" class="nav-link text-gray-600 hover:text-blue-500">Features</a>
                <a href="#" class="nav-link text-gray-600 hover:text-blue-500">Pricing</a>
                <a href="#" class="nav-link text-gray-600 hover:text-blue-500">Testimonials</a>
                <a href="#" class="nav-link text-gray-600 hover:text-blue-500">Contact</a>
            </div>
            
            <div class="hidden md:flex space-x-4">
                <a href="{{route('login')}}" class="px-4 py-2 text-gray-600 hover:text-blue-500 font-medium">Login</a>
            </div>
            
            <div class="md:hidden">
                <button id="menu-toggle" class="text-gray-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu hidden md:hidden bg-white py-4 px-4 absolute w-full shadow-lg">
            <div class="flex flex-col space-y-4">
                <a href="#" class="text-gray-600 hover:text-blue-500 py-2">Home</a>
                <a href="#" class="text-gray-600 hover:text-blue-500 py-2">Features</a>
                <a href="#" class="text-gray-600 hover:text-blue-500 py-2">Pricing</a>
                <a href="#" class="text-gray-600 hover:text-blue-500 py-2">Testimonials</a>
                <a href="#" class="text-gray-600 hover:text-blue-500 py-2">Contact</a>
                <div class="pt-4 border-t border-gray-100 flex flex-col space-y-3">
                    <a href="#" class="px-4 py-2 text-center text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50">Login</a>
                    <a href="#" class="px-4 py-2 text-center bg-blue-500 text-white rounded-lg hover:bg-blue-600">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero pt-32 pb-24 text-white">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Revolutionize Your HR Management</h1>
            <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto">An all-in-one platform to streamline your HR processes, from recruitment to retirement.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="#" class="px-8 py-4 bg-white text-blue-600 font-semibold rounded-lg shadow-lg hover:bg-gray-100 transition duration-300">Get Started Free</a>
                <a href="#" class="px-8 py-4 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-600 transition duration-300">Watch Demo</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">Powerful HR Features</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-12">Our comprehensive platform includes everything you need to manage your workforce efficiently.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-gray-50 p-8 rounded-xl border border-gray-100">
                    <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-tasks text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Assignment Management</h3>
                    <p class="text-gray-600 mb-4">Track and manage employee assignments with real-time status updates and completion tracking.</p>
                    <a href="#" class="text-blue-500 font-medium flex items-center hover:text-blue-700">
                        Learn more
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
                
                <!-- Feature 2 -->
                <div class="feature-card bg-gray-50 p-8 rounded-xl border border-gray-100">
                    <div class="w-14 h-14 bg-purple-100 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-graduation-cap text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Training & Development</h3>
                    <p class="text-gray-600 mb-4">Create, track, and manage employee training programs with progress monitoring and certification.</p>
                    <a href="#" class="text-blue-500 font-medium flex items-center hover:text-blue-700">
                        Learn more
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
                
                <!-- Feature 3 -->
                <div class="feature-card bg-gray-50 p-8 rounded-xl border border-gray-100">
                    <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-heartbeat text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Health Awareness</h3>
                    <p class="text-gray-600 mb-4">Monitor employee wellness, track health metrics, and promote a healthy workplace environment.</p>
                    <a href="#" class="text-blue-500 font-medium flex items-center hover:text-blue-700">
                        Learn more
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
                
                <!-- Feature 4 -->
                <div class="feature-card bg-gray-50 p-8 rounded-xl border border-gray-100">
                    <div class="w-14 h-14 bg-orange-100 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-chart-bar text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Reports & Analytics</h3>
                    <p class="text-gray-600 mb-4">Generate detailed reports and gain insights with our powerful analytics dashboard.</p>
                    <a href="#" class="text-blue-500 font-medium flex items-center hover:text-blue-700">
                        Learn more
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
                
                <!-- Feature 5 -->
                <div class="feature-card bg-gray-50 p-8 rounded-xl border border-gray-100">
                    <div class="w-14 h-14 bg-red-100 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-user-friends text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Recruitment Management</h3>
                    <p class="text-gray-600 mb-4">Streamline your hiring process from job posting to onboarding with our applicant tracking system.</p>
                    <a href="#" class="text-blue-500 font-medium flex items-center hover:text-blue-700">
                        Learn more
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
                
                <!-- Feature 6 -->
                <div class="feature-card bg-gray-50 p-8 rounded-xl border border-gray-100">
                    <div class="w-14 h-14 bg-indigo-100 rounded-lg flex items-center justify-center mb-6">
                        <i class="fas fa-file-invoice-dollar text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Payroll & Compensation</h3>
                    <p class="text-gray-600 mb-4">Automate payroll processing, manage benefits, and handle compensation efficiently.</p>
                    <a href="#" class="text-blue-500 font-medium flex items-center hover:text-blue-700">
                        Learn more
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">What Our Clients Say</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-12">Hear from companies that have transformed their HR processes with HireUps.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="testimonial-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 font-semibold">JD</span>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold">John Davis</h4>
                            <p class="text-gray-500 text-sm">HR Director, TechCorp</p>
                        </div>
                    </div>
                    <p class="text-gray-600">"HireUps has transformed our HR operations. The assignment tracking feature alone has saved us 15 hours per week in administrative work."</p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="testimonial-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <span class="text-purple-600 font-semibold">SM</span>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold">Sarah Mitchell</h4>
                            <p class="text-gray-500 text-sm">CEO, Innovate Inc.</p>
                        </div>
                    </div>
                    <p class="text-gray-600">"The training and development module is exceptional. We've seen a 40% increase in employee skill development since implementation."</p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="testimonial-card p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <span class="text-green-600 font-semibold">RJ</span>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold">Robert Johnson</h4>
                            <p class="text-gray-500 text-sm">Operations Manager, Growth Solutions</p>
                        </div>
                    </div>
                    <p class="text-gray-600">"The analytics and reporting capabilities have given us insights we never had before. We've optimized our workforce based on data-driven decisions."</p>
                    <div class="flex mt-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-16 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready to Transform Your HR Management?</h2>
            <p class="text-xl mb-10 max-w-2xl mx-auto">Join thousands of companies that have streamlined their HR processes with HireUps.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="#" class="px-8 py-4 bg-white text-blue-600 font-semibold rounded-lg shadow-lg hover:bg-gray-100 transition duration-300">Get Started Free</a>
                <a href="#" class="px-8 py-4 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-600 transition duration-300">Schedule a Demo</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-6">
                        <img src="{{ asset('images/logo.png') }}" alt="HireUps" class="h-12 height: 32px;">
                        <h3 class="text-xl font-semibold ml-2">HireUps</h3>
                    </div>
                    <p class="text-gray-300 mb-6">Revolutionizing HR management for businesses of all sizes with our comprehensive platform.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-6">Product</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white">Features</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Pricing</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Case Studies</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Testimonials</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-6">Resources</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white">Blog</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Help Center</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Webinars</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Developers</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-6">Contact</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-400"></i>
                            <span class="text-gray-300">123 Business Ave, Suite 100<br>Philippines, CA 94107</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-3 text-blue-400"></i>
                            <span class="text-gray-300">+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-blue-400"></i>
                            <span class="text-gray-300">info@hireups.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">© 2023 HireUps. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        
        document.getElementById('menu-toggle').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
      
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
              
                    const mobileMenu = document.getElementById('mobile-menu');
                    mobileMenu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>