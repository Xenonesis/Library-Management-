<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - Modern Digital Library Solution</title>
    <meta name="description" content="Professional Library Management System with comprehensive book tracking, student management, and lending operations.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }
        
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='7' cy='7' r='7'/%3E%3Ccircle cx='53' cy='7' r='7'/%3E%3Ccircle cx='7' cy='53' r='7'/%3E%3Ccircle cx='53' cy='53' r='7'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            z-index: 0;
        }
        
        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .hero-text h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-text .subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid white;
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .system-preview {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2rem;
            max-width: 400px;
            width: 100%;
        }
        
        .preview-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 1.5rem 1rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .features {
            padding: 5rem 0;
            background: #f8f9fa;
        }
        
        .features-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .features-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .feature-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: block;
        }
        
        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
            font-weight: 600;
        }
        
        .feature-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
        }
        
        .feature-list li {
            padding: 0.5rem 0;
            color: #555;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .feature-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
        }
        
        .api-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .api-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }
        
        .api-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .api-section .subtitle {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 3rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .api-demo {
            background: #1a1a1a;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: left;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            color: #f8f9fa;
            overflow-x: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .api-demo .method {
            color: #4CAF50;
            font-weight: bold;
        }
        
        .api-demo .url {
            color: #2196F3;
        }
        
        .api-demo .json {
            color: #FF9800;
        }
        
        .tech-stack {
            padding: 4rem 0;
            background: white;
        }
        
        .tech-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }
        
        .tech-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .tech-item {
            padding: 1.5rem;
            border-radius: 12px;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .tech-item:hover {
            border-color: #667eea;
            background: white;
            transform: translateY(-3px);
        }
        
        .tech-item h4 {
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .footer {
            background: #2c3e50;
            color: white;
            padding: 2rem 0;
            text-align: center;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .quick-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .quick-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .quick-links a:hover {
            color: white;
        }
        
        @media (max-width: 768px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }
            
            .hero-text h1 {
                font-size: 2.5rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                justify-content: center;
            }
            
            .tech-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
            
            .quick-links {
                flex-direction: column;
                gap: 1rem;
            }
        }
        
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .floating-book {
            position: absolute;
            font-size: 2rem;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-book:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .floating-book:nth-child(2) {
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }
        
        .floating-book:nth-child(3) {
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .status-indicator {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background: rgba(40, 167, 69, 0.9);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="status-indicator pulse">
        🟢 System Online
    </div>
    
    <section class="hero">
        <div class="floating-elements">
            <div class="floating-book">📚</div>
            <div class="floating-book">📖</div>
            <div class="floating-book">📕</div>
        </div>
        
        <div class="hero-content">
            <div class="hero-text">
                <h1>Modern Library Management System</h1>
                <p class="subtitle">
                    Streamline your library operations with our comprehensive digital solution. 
                    Manage books, students, and lending operations with ease through both 
                    web interface and RESTful API.
                </p>
                <div class="cta-buttons">
                    <a href="/login" class="btn btn-secondary">
                        🚀 Launch System
                    </a>
                    <a href="#features" class="btn btn-primary">
                        📖 Learn More
                    </a>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="system-preview">
                    <div class="preview-stats">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo e(\App\Models\Book::count()); ?></div>
                            <div class="stat-label">Books</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo e(\App\Models\Student::count()); ?></div>
                            <div class="stat-label">Students</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo e(\App\Models\BookAssignment::whereNull('returned_date')->count()); ?></div>
                            <div class="stat-label">Active Loans</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo e(\App\Models\Book::sum('available_copies')); ?></div>
                            <div class="stat-label">Available</div>
                        </div>
                    </div>
                    <div style="text-align: center; opacity: 0.8;">
                        <strong>Real-time Library Statistics</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="features" id="features">
        <div class="features-container">
            <h2>Complete Library Solution</h2>
            <p class="features-subtitle">
                Everything you need to run a modern library efficiently, from book cataloging 
                to student management and automated lending operations.
            </p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">📚</span>
                    <h3>Book Management</h3>
                    <p>Complete CRUD operations for your book collection with smart inventory tracking.</p>
                    <ul class="feature-list">
                        <li>Add, edit, and remove books</li>
                        <li>ISBN validation and uniqueness</li>
                        <li>Automatic inventory management</li>
                        <li>Real-time availability tracking</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">🎓</span>
                    <h3>Student Management</h3>
                    <p>Register and manage student accounts with comprehensive profiles.</p>
                    <ul class="feature-list">
                        <li>Student registration system</li>
                        <li>Unique ID validation</li>
                        <li>Contact information management</li>
                        <li>Borrowing history tracking</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">📋</span>
                    <h3>Lending System</h3>
                    <p>Sophisticated book assignment and return tracking with due date management.</p>
                    <ul class="feature-list">
                        <li>Book assignment with due dates</li>
                        <li>Overdue detection and alerts</li>
                        <li>Return processing automation</li>
                        <li>Lending statistics and reports</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">🔐</span>
                    <h3>Secure Authentication</h3>
                    <p>Laravel Sanctum-powered authentication for both web and API access.</p>
                    <ul class="feature-list">
                        <li>Token-based API authentication</li>
                        <li>Session-based web login</li>
                        <li>Secure password handling</li>
                        <li>Role-based access control</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">📱</span>
                    <h3>Responsive Design</h3>
                    <p>Beautiful, modern interface that works perfectly on all devices.</p>
                    <ul class="feature-list">
                        <li>Mobile-first responsive design</li>
                        <li>Intuitive user interface</li>
                        <li>Professional styling</li>
                        <li>Accessible navigation</li>
                    </ul>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">🔗</span>
                    <h3>RESTful API</h3>
                    <p>Complete API for integration with external systems and custom applications.</p>
                    <ul class="feature-list">
                        <li>Full REST API coverage</li>
                        <li>JSON responses</li>
                        <li>Comprehensive documentation</li>
                        <li>Easy integration</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <section class="api-section">
        <div class="api-container">
            <h2>Developer-Friendly API</h2>
            <p class="subtitle">
                Integrate our library system with your existing applications using our comprehensive RESTful API.
                Perfect for mobile apps, third-party integrations, and automated systems.
            </p>
            
            <div class="api-demo">
<span class="method">POST</span> <span class="url">http://localhost:8000/api/login</span>
<span class="json">{
  "email": "librarian@example.com",
  "password": "password123"
}</span>

<span class="method">GET</span> <span class="url">http://localhost:8000/api/books</span>
Authorization: Bearer {token}

<span class="method">POST</span> <span class="url">http://localhost:8000/api/assign-book</span>
<span class="json">{
  "book_id": 1,
  "student_id": 1,
  "assigned_date": "2025-09-03",
  "due_date": "2025-09-17"
}</span>
            </div>
            
            <div style="margin-top: 2rem;">
                <a href="/API_TESTING.md" class="btn btn-secondary">📖 View API Documentation</a>
            </div>
        </div>
    </section>
    
    <section class="tech-stack">
        <div class="tech-container">
            <h2>Built with Modern Technology</h2>
            <div class="tech-grid">
                <div class="tech-item">
                    <h4>🏗️ Laravel 9</h4>
                    <p>Robust PHP framework</p>
                </div>
                <div class="tech-item">
                    <h4>🔐 Laravel Sanctum</h4>
                    <p>API authentication</p>
                </div>
                <div class="tech-item">
                    <h4>🗃️ SQLite Database</h4>
                    <p>Reliable data storage</p>
                </div>
                <div class="tech-item">
                    <h4>🎨 Modern CSS</h4>
                    <p>Responsive design</p>
                </div>
                <div class="tech-item">
                    <h4>📡 RESTful API</h4>
                    <p>Standard protocols</p>
                </div>
                <div class="tech-item">
                    <h4>⚡ Real-time Updates</h4>
                    <p>Live data tracking</p>
                </div>
            </div>
        </div>
    </section>
    
    <footer class="footer">
        <div class="footer-content">
            <div class="quick-links">
                <a href="/login">System Login</a>
                <a href="/dashboard">Dashboard</a>
                <a href="#features">Features</a>
                <a href="/API_TESTING.md">API Docs</a>
            </div>
            <p>&copy; 2025 Library Management System. Built with ❤️ using Laravel.</p>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\Users\addy\Downloads\library-management-api\resources\views/welcome.blade.php ENDPATH**/ ?>