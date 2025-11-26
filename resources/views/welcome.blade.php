<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - Modern Digital Library Solution</title>
    <meta name="description" content="Professional Library Management System with comprehensive book tracking, student management, and lending operations.">
    <style>
        :root {
            --bg-color: #ffffff;
            --text-color: #33333;
            --hero-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-bg: #ffffff;
            --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --border-color: #f0f0f0;
            --feature-card-bg: #ffffff;
            --feature-card-hover: #f8f9fa;
            --api-bg: #1a1a1a;
            --api-text: #f8f9fa;
            --tech-bg: #f8f9fa;
            --tech-border: #e9ecef;
            --footer-bg: #2c3e50;
            --btn-primary-bg: rgba(255, 255, 255, 0.2);
            --btn-primary-border: rgba(255, 255, 255, 0.3);
            --btn-primary-hover: rgba(255, 255, 255, 0.3);
            --btn-secondary-bg: white;
            --btn-secondary-color: #667eea;
            --btn-secondary-border: white;
            --btn-secondary-hover: rgba(255, 255, 255, 0.95);
            --preview-bg: rgba(255, 255, 255, 0.1);
            --preview-border: rgba(255, 255, 255, 0.2);
            --stat-card-bg: rgba(255, 255, 25, 0.15);
            --stat-card-border: rgba(255, 255, 255, 0.2);
            --features-bg: #f8f9fa;
            --api-section-bg: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            --tech-item-bg: #f8f9fa;
            --tech-item-border: #e9ecef;
            --tech-item-hover-bg: #ffffff;
            --tech-item-hover-border: #667eea;
        }

        .dark-mode,
        [data-theme="dark"] {
            --bg-color: #1a1a1a;
            --text-color: #e0e0e0;
            --hero-bg: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --card-bg: #2d2d2d;
            --card-shadow: 0 5px 15px rgba(0, 0, 0.3);
            --border-color: #404040;
            --feature-card-bg: #2d2d2d;
            --feature-card-hover: #3d3d3d;
            --api-bg: #121212;
            --api-text: #e0e0e0;
            --tech-bg: #252525;
            --tech-border: #404040;
            --footer-bg: #151515;
            --btn-primary-bg: rgba(255, 255, 255, 0.1);
            --btn-primary-border: rgba(255, 255, 255, 0.2);
            --btn-primary-hover: rgba(255, 255, 255, 0.2);
            --btn-secondary-bg: #333333;
            --btn-secondary-color: #90a4ae;
            --btn-secondary-border: #404040;
            --btn-secondary-hover: #404040;
            --preview-bg: rgba(255, 255, 255, 0.05);
            --preview-border: rgba(255, 255, 255, 0.1);
            --stat-card-bg: rgba(255, 255, 255, 0.1);
            --stat-card-border: rgba(255, 255, 255, 0.1);
            --features-bg: #252525;
            --api-section-bg: linear-gradient(135deg, #252525 0%, #1e1e1e 100%);
            --tech-item-bg: #252525;
            --tech-item-border: #404040;
            --tech-item-hover-bg: #333333;
            --tech-item-hover-border: #764ba2;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--bg-color);
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        .hero {
            background: var(--hero-bg);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 2rem 0;
            box-sizing: border-box;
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
            min-height: calc(100vh - 4rem);
            box-sizing: border-box;
        }
        
        .hero-text {
            animation: slideInLeft 1s ease-out;
        }
        
        .hero-visual {
            animation: slideInRight 1s ease-out;
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .hero-text h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .hero-text .subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            line-height: 1.6;
            font-weight: 300;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1rem;
            align-items: center;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            justify-content: center;
            min-width: 160px;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0.2);
        }
        
        .btn:active {
            transform: translateY(-1px);
        }
        
        .btn-primary {
            background: var(--btn-primary-bg);
            color: white;
            backdrop-filter: blur(10px);
            border: 2px solid var(--btn-primary-border);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover {
            background: var(--btn-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .btn-secondary {
            background: var(--btn-secondary-bg);
            color: var(--btn-secondary-color);
            border: 2px solid var(--btn-secondary-border);
        }
        
        .btn-secondary:hover {
            background: var(--btn-secondary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .system-preview {
            background: var(--preview-bg);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid var(--preview-border);
            padding: 2rem;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 50px rgba(0, 0, 0.2);
            transform: perspective(10px) rotateY(-5deg);
            transition: transform 0.5s ease;
        }
        
        .system-preview:hover {
            transform: perspective(1000px) rotateY(0deg);
        }
        
        .preview-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-card {
            background: var(--stat-card-bg);
            border-radius: 12px;
            padding: 1.5rem 1rem;
            text-align: center;
            border: 1px solid var(--stat-card-border);
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .features {
            padding: 5rem 0;
            background: var(--features-bg);
            position: relative;
        }
        
        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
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
            color: var(--text-color);
        }
        
        .features-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: var(--text-color);
            opacity: 0.8;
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
            background: var(--feature-card-bg);
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            background: var(--feature-card-hover);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: block;
        }
        
        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text-color);
            font-weight: 600;
        }
        
        .feature-card p {
            color: var(--text-color);
            opacity: 0.8;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
        }
        
        .feature-list li {
            padding: 0.5rem 0;
            color: var(--text-color);
            opacity: 0.9;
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
            background: var(--api-section-bg);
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
            color: var(--text-color);
        }
        
        .api-section .subtitle {
            font-size: 1.1rem;
            color: var(--text-color);
            opacity: 0.8;
            margin-bottom: 3rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .api-demo {
            background: var(--api-bg);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: left;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            color: var(--api-text);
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
            background: var(--tech-bg);
        }
        
        .tech-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }
        
        .tech-container h2 {
            color: var(--text-color);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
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
            background: var(--tech-item-bg);
            border: 2px solid var(--tech-item-border);
            transition: all 0.3s ease;
        }
        
        .tech-item:hover {
            border-color: var(--tech-item-hover-border);
            background: var(--tech-item-hover-bg);
            transform: translateY(-3px);
        }
        
        .tech-item h4 {
            margin-bottom: 0.5rem;
            color: var(--text-color);
        }
        
        .tech-item p {
            color: var(--text-color);
            opacity: 0.8;
        }
        
        .footer {
            background: var(--footer-bg);
            color: white;
            padding: 2rem 0;
            text-align: center;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .footer-section h4 {
            margin-bottom: 1rem;
            color: white;
            font-size: 1.1rem;
        }
        
        .footer-section p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0.25rem 0;
        }
        
        .footer-links a:hover {
            color: #3498db;
            transform: translateX(5px);
        }
        
        .footer-controls {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .theme-toggle-btn,
        .install-pwa-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .theme-toggle-btn:hover,
        .install-pwa-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .pwa-status {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .connection-online {
            color: #2ecc71;
        }
        
        .connection-offline {
            color: #e74c3c;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 2rem;
            padding-top: 1rem;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 2rem;
            padding-right: 2rem;
        }
        
        .footer-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .badge-pwa,
        .badge-responsive,
        .badge-secure {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .badge-pwa {
            background: rgba(52, 152, 219, 0.2);
            border-color: rgba(52, 152, 219, 0.3);
        }
        
        .badge-responsive {
            background: rgba(46, 204, 113, 0.2);
            border-color: rgba(46, 204, 113, 0.3);
        }
        
        .badge-secure {
            background: rgba(155, 89, 182, 0.2);
            border-color: rgba(155, 89, 182, 0.3);
        }
        
        /* Footer responsive design */
        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .footer-badges {
                justify-content: center;
            }
            
            .footer-controls {
                align-items: center;
            }
        }
        
        @media (max-width: 480px) {
            .theme-toggle-btn,
            .install-pwa-btn {
                font-size: 0.8rem;
                padding: 0.5rem 0.75rem;
            }
            
            .footer-badges {
                flex-direction: column;
                align-items: center;
            }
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
                min-height: auto;
                padding: 1rem;
            }
            
            .hero {
                min-height: auto;
                padding: 2rem 0;
            }
            
            .hero-text h1 {
                font-size: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                justify-content: center;
                flex-direction: column;
                align-items: center;
                gap: 1rem;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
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
        
        @media (min-width: 1400px) {
            .hero-content {
                max-width: 1400px;
            }
            
            .hero-text h1 {
                font-size: 3.5rem;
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
            pointer-events: none;
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        
        .stats-updating {
            opacity: 0.7;
            transform: scale(0.98);
        }
        
        .stat-number.updating {
            color: #667eea;
            transform: scale(1.05);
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
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        🚀 Go to Dashboard
                    </a>
                    <a href="#features" class="btn btn-primary">
                        📖 Learn More
                    </a>
                    <form method="POST" action="{{ route('web.logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="background: rgba(231, 76, 60, 0.2); border-color: rgba(231, 76, 60, 0.3);">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="system-preview">
                    <div class="preview-stats">
                        <div class="stat-card">
                            <div class="stat-number" id="total-books">{{ \App\Models\Book::count() }}</div>
                            <div class="stat-label">Books</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="total-students">{{ \App\Models\Student::count() }}</div>
                            <div class="stat-label">Students</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="active-loans">{{ \App\Models\BookAssignment::whereNull('returned_date')->count() }}</div>
                            <div class="stat-label">Active Loans</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="available-books">{{ \App\Models\Book::sum('available_copies') ?? 0 }}</div>
                            <div class="stat-label">Available</div>
                        </div>
                    </div>
                    <div style="text-align: center; opacity: 0.8;">
                        <strong>Real-time Library Statistics</strong>
                        <div style="font-size: 0.75rem; margin-top: 0.25rem; opacity: 0.7;">
                            <span>Last updated: </span>
                            <span id="last-updated">{{ now()->format('H:i:s') }}</span>
                            <span id="update-indicator" style="color: #28a745; margin-left: 0.5rem;">●</span>
                        </div>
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
            <div class="footer-section">
                <h4>📚 Library Management</h4>
                <p>Modern digital library solution for efficient book and student management.</p>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <div class="footer-links">
                    <a href="{{ route('login') }}">System Login</a>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="#features">Features</a>
                    <a href="/API_TESTING.md">API Documentation</a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Settings</h4>
                <div class="footer-controls">
                    <button id="welcome-theme-toggle" class="theme-toggle-btn">
                        <span class="theme-icon">🌙</span>
                        <span class="theme-text">Dark Mode</span>
                    </button>
                    <button id="welcome-install-pwa" class="install-pwa-btn" style="display: none;">
                        <span>📱</span>
                        <span>Install App</span>
                    </button>
                    <div class="pwa-status">
                        <span id="welcome-pwa-status">Web App</span>
                        <span id="welcome-connection-status" class="connection-online">🟢 Online</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 Library Management System. Built with ❤️ using Laravel & PWA Technology.</p>
            <div class="footer-badges">
                <span class="badge-pwa">PWA Ready</span>
                <span class="badge-responsive">Mobile Optimized</span>
                <span class="badge-secure">Secure</span>
            </div>
        </div>
    </footer>
    
    <script>
        // Check for saved theme preference or respect OS preference
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        // Toggle theme function
        function toggleTheme() {
            const currentTheme = localStorage.getItem('theme') || 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            // Apply theme to both body class and data attribute for compatibility
            if (newTheme === 'dark') {
                document.body.classList.add('dark-mode');
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.body.classList.remove('dark-mode');
                document.documentElement.setAttribute('data-theme', 'light');
            }
            
            localStorage.setItem('theme', newTheme);
            
            // Update welcome theme toggle button
            const welcomeThemeToggle = document.getElementById('welcome-theme-toggle');
            if (welcomeThemeToggle) {
                const themeIcon = welcomeThemeToggle.querySelector('.theme-icon');
                const themeText = welcomeThemeToggle.querySelector('.theme-text');
                
                if (themeIcon && themeText) {
                    if (newTheme === 'dark') {
                        themeIcon.textContent = '☀️';
                        themeText.textContent = 'Light Mode';
                    } else {
                        themeIcon.textContent = '🌙';
                        themeText.textContent = 'Dark Mode';
                    }
                }
            }
            
            // Update old theme toggle if it exists (legacy support)
            const oldThemeToggle = document.getElementById('theme-toggle');
            if (oldThemeToggle) {
                oldThemeToggle.textContent = newTheme === 'dark' ? '☀️' : '🌙';
            }
        }

        function initializeTheme() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            
            // Apply theme to both body class and data attribute for compatibility
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.body.classList.remove('dark-mode');
                document.documentElement.setAttribute('data-theme', 'light');
            }
            
            // Update welcome theme toggle button
            const welcomeThemeToggle = document.getElementById('welcome-theme-toggle');
            if (welcomeThemeToggle) {
                const themeIcon = welcomeThemeToggle.querySelector('.theme-icon');
                const themeText = welcomeThemeToggle.querySelector('.theme-text');
                
                if (themeIcon && themeText) {
                    if (savedTheme === 'dark') {
                        themeIcon.textContent = '☀️';
                        themeText.textContent = 'Light Mode';
                    } else {
                        themeIcon.textContent = '🌙';
                        themeText.textContent = 'Dark Mode';
                    }
                }
            }
            
            // Update old theme toggle if it exists (legacy support)
            const oldThemeToggle = document.getElementById('theme-toggle');
            if (oldThemeToggle) {
                oldThemeToggle.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
            }
        }

        // Initialize theme on page load
        initializeTheme();
        
        // Add event listeners for all theme toggle buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Welcome page theme toggle button
            const welcomeThemeToggle = document.getElementById('welcome-theme-toggle');
            if (welcomeThemeToggle) {
                welcomeThemeToggle.addEventListener('click', toggleTheme);
            }
            
            // Old theme toggle button (legacy support)
            const oldThemeToggle = document.getElementById('theme-toggle');
            if (oldThemeToggle) {
                oldThemeToggle.addEventListener('click', toggleTheme);
            }
        });
        
        // PWA functionality for welcome page
        document.addEventListener('DOMContentLoaded', function() {
            const installButton = document.getElementById('welcome-install-pwa');
            const pwaStatusText = document.getElementById('welcome-pwa-status');
            const connectionStatus = document.getElementById('welcome-connection-status');
            let deferredPrompt;
            
            // Register Service Worker
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js')
                    .then((registration) => {
                        console.log('SW registered: ', registration);
                        if (pwaStatusText) pwaStatusText.textContent = 'PWA Ready';
                    })
                    .catch((registrationError) => {
                        console.log('SW registration failed: ', registrationError);
                        if (pwaStatusText) pwaStatusText.textContent = 'Web App';
                    });
            }
            
            // PWA Install Prompt
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                if (installButton) {
                    installButton.style.display = 'flex';
                }
            });
            
            if (installButton) {
                installButton.addEventListener('click', async () => {
                    if (deferredPrompt) {
                        deferredPrompt.prompt();
                        const { outcome } = await deferredPrompt.userChoice;
                        console.log(`User response to the install prompt: ${outcome}`);
                        deferredPrompt = null;
                        installButton.style.display = 'none';
                    }
                });
            }
            
            // Connection status
            function updateConnectionStatus() {
                if (connectionStatus) {
                    if (navigator.onLine) {
                        connectionStatus.textContent = '🟢 Online';
                        connectionStatus.className = 'connection-online';
                    } else {
                        connectionStatus.textContent = '🔴 Offline';
                        connectionStatus.className = 'connection-offline';
                    }
                }
            }
            
            window.addEventListener('online', updateConnectionStatus);
            window.addEventListener('offline', updateConnectionStatus);
            updateConnectionStatus();
        });
        
        // Real-time statistics functionality
        document.addEventListener('DOMContentLoaded', function() {
            let statisticsUpdateInterval;
            const updateIndicator = document.getElementById('update-indicator');
            
            // Function to animate the update indicator
            function animateUpdateIndicator() {
                if (updateIndicator) {
                    updateIndicator.style.color = '#ffc107';
                    updateIndicator.textContent = '⟳';
                    
                    setTimeout(() => {
                        updateIndicator.style.color = '#28a745';
                        updateIndicator.textContent = '●';
                    }, 500);
                }
            }
            
            // Function to animate number changes
            function animateNumber(element, newValue) {
                const currentValue = parseInt(element.textContent) || 0;
                if (currentValue !== newValue) {
                    element.style.transform = 'scale(1.1)';
                    element.style.color = '#667eea';
                    
                    setTimeout(() => {
                        element.textContent = newValue;
                        element.style.transform = 'scale(1)';
                        element.style.color = '';
                    }, 200);
                }
            }
            
            // Function to fetch and update statistics
            async function updateStatistics() {
                try {
                    animateUpdateIndicator();
                    
                    const response = await fetch('/api/statistics');
                    if (!response.ok) {
                        throw new Error('Failed to fetch statistics');
                    }
                    
                    const result = await response.json();
                    
                    if (result.success && result.data) {
                        const data = result.data;
                        
                        // Update statistics with animation
                        const totalBooksEl = document.getElementById('total-books');
                        const totalStudentsEl = document.getElementById('total-students');
                        const activeLoansEl = document.getElementById('active-loans');
                        const availableBooksEl = document.getElementById('available-books');
                        const lastUpdatedEl = document.getElementById('last-updated');
                        
                        if (totalBooksEl) animateNumber(totalBooksEl, data.totalBooks);
                        if (totalStudentsEl) animateNumber(totalStudentsEl, data.totalStudents);
                        if (activeLoansEl) animateNumber(activeLoansEl, data.activeLoans);
                        if (availableBooksEl) animateNumber(availableBooksEl, data.availableBooks);
                        
                        // Update last updated time
                        if (lastUpdatedEl) {
                            const updateTime = new Date(data.lastUpdated);
                            lastUpdatedEl.textContent = updateTime.toLocaleTimeString();
                        }
                    }
                } catch (error) {
                    console.error('Error updating statistics:', error);
                    
                    // Show error indicator
                    if (updateIndicator) {
                        updateIndicator.style.color = '#dc3545';
                        updateIndicator.textContent = '✗';
                        
                        setTimeout(() => {
                            updateIndicator.style.color = '#28a745';
                            updateIndicator.textContent = '●';
                        }, 2000);
                    }
                }
            }
            
            // Initial statistics update
            updateStatistics();
            
            // Set up automatic updates every 10 seconds
            statisticsUpdateInterval = setInterval(updateStatistics, 10000);
            
            // Update statistics when page becomes visible
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    updateStatistics();
                }
            });
            
            // Clean up interval when page is unloaded
            window.addEventListener('beforeunload', function() {
                if (statisticsUpdateInterval) {
                    clearInterval(statisticsUpdateInterval);
                }
            });
        });
    </script>
</body>
</html>
