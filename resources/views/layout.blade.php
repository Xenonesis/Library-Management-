<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Library Management System')</title>
    
    <!-- PWA Meta Tags -->
    <meta name="description" content="Modern Library Management System with comprehensive book tracking, student management, and lending operations">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="LibraryMS">
    <meta name="msapplication-TileColor" content="#667eea">
    <meta name="msapplication-config" content="/browserconfig.xml">
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    
    <!-- PWA Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/icon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/icons/icon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/icon-180x180.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/icons/icon-152x152.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/icons/icon-144x144.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/icons/icon-120x120.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/icons/icon-114x114.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/icons/icon-76x76.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/icons/icon-72x72.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/icons/icon-60x60.png">
    <link rel="apple-touch-icon" sizes="57x57" href="/icons/icon-57x57.png">
    
    <!-- Splash Screens for iOS -->
    <link rel="apple-touch-startup-image" href="/splash/iphone5_splash.png" media="(device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2)">
    <link rel="apple-touch-startup-image" href="/splash/iphone6_splash.png" media="(device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2)">
    <link rel="apple-touch-startup-image" href="/splash/iphoneplus_splash.png" media="(device-width: 621px) and (device-height: 1104px) and (-webkit-device-pixel-ratio: 3)">
    <link rel="apple-touch-startup-image" href="/splash/iphonex_splash.png" media="(device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3)">
    <link rel="apple-touch-startup-image" href="/splash/ipad_splash.png" media="(device-width: 768px) and (device-height: 1024px) and (-webkit-device-pixel-ratio: 2)">
    <link rel="apple-touch-startup-image" href="/splash/ipadpro1_splash.png" media="(device-width: 834px) and (device-height: 1112px) and (-webkit-device-pixel-ratio: 2)">
    <link rel="apple-touch-startup-image" href="/splash/ipadpro3_splash.png" media="(device-width: 1024px) and (device-height: 1366px) and (-webkit-device-pixel-ratio: 2)">
    <style>
        :root {
            --bg-color: #f8f9fa;
            --text-color: #333;
            --header-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-bg: #ffffff;
            --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --border-color: #eee;
            --table-header-bg: #f8f9fa;
            --form-border: #e1e5e9;
            --form-focus: #667eea;
            --form-focus-shadow: rgba(102, 126, 234, 0.1);
            --alert-success-bg: #d4edda;
            --alert-success-text: #155724;
            --alert-success-border: #c3e6cb;
            --alert-danger-bg: #f8d7da;
            --alert-danger-text: #721c24;
            --alert-danger-border: #f5c6cb;
            --alert-warning-bg: #fff3cd;
            --alert-warning-text: #856404;
            --alert-warning-border: #ffeaa7;
            --btn-primary-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --btn-secondary-bg: #6c757d;
            --btn-success-bg: #28a745;
            --btn-danger-bg: #dc3545;
            --btn-hover-shadow: rgba(102, 126, 234, 0.3);
            --nav-hover: rgba(255, 255, 255, 0.2);
            --nav-active: rgba(255, 255, 255, 0.3);
            --logout-btn-bg: rgba(255, 255, 255, 0.2);
            --logout-btn-border: rgba(255, 255, 255, 0.3);
            --logout-btn-hover: rgba(255, 255, 255, 0.3);
            --table-row-hover: #f8f9fa;
            --badge-success-bg: #28a745;
            --badge-warning-bg: #ffc107;
            --badge-warning-text: #000;
            --badge-danger-bg: #dc3545;
            --footer-bg: #2c3e50;
            --footer-text: #ecf0f1;
            --footer-link: #bdc3c7;
            --footer-link-hover: #3498db;
        }

        .dark-mode {
            --bg-color: #1a1a1a;
            --text-color: #e0e0e0;
            --header-bg: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --card-bg: #2d2d2d;
            --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            --border-color: #404040;
            --table-header-bg: #333333;
            --form-border: #404040;
            --form-focus: #764ba2;
            --form-focus-shadow: rgba(118, 75, 162, 0.3);
            --alert-success-bg: #1e3a21;
            --alert-success-text: #a3d9a5;
            --alert-success-border: #2d5a34;
            --alert-danger-bg: #4d1c24;
            --alert-danger-text: #f8d7da;
            --alert-danger-border: #721c24;
            --alert-warning-bg: #5a4f1f;
            --alert-warning-text: #fff3cd;
            --alert-warning-border: #856404;
            --btn-primary-bg: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --btn-secondary-bg: #5a6268;
            --btn-success-bg: #218838;
            --btn-danger-bg: #c82333;
            --btn-hover-shadow: rgba(44, 62, 80, 0.3);
            --nav-hover: rgba(255, 255, 255, 0.1);
            --nav-active: rgba(255, 255, 255, 0.2);
            --logout-btn-bg: rgba(255, 255, 255, 0.1);
            --logout-btn-border: rgba(255, 255, 255, 0.2);
            --logout-btn-hover: rgba(255, 255, 255, 0.2);
            --table-row-hover: #333333;
            --badge-success-bg: #218838;
            --badge-warning-bg: #e0a800;
            --badge-warning-text: #000;
            --badge-danger-bg: #c82333;
            --footer-bg: #1a1a1a;
            --footer-text: #e0e0e0;
            --footer-link: #bdc3c7;
            --footer-link-hover: #3498db;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            transition: background-color 0.3s ease, color 0.3s ease;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Smooth page transitions */
        .page-transition {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Loading animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Floating animation for decorative elements */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Pulse animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        /* Slide in from left */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Scale in animation */
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .header {
            background: var(--header-bg);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo h1 {
            font-size: 1.5rem;
            margin: 0;
        }
        
        .nav {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: background-color 0.3s ease;
            font-size: 0.9rem;
        }
        
        .nav a:hover {
            background-color: var(--nav-hover);
        }
        
        .nav a.active {
            background-color: var(--nav-active);
            font-weight: 600;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-left: 1rem;
            padding-left: 1rem;
            border-left: 1px solid rgba(255,255,255,0.3);
        }
        
        .logout-btn {
            background: var(--logout-btn-bg);
            color: white;
            border: 1px solid var(--logout-btn-border);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            cursor: pointer;
        }
        
        .logout-btn:hover {
            background: var(--logout-btn-hover);
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
            flex: 1;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .page-header h1 {
            color: var(--text-color);
            font-size: 2rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .btn-primary {
            background: var(--btn-primary-bg);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--btn-hover-shadow);
        }
        
        .btn-secondary {
            background: var(--btn-secondary-bg);
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-success {
            background: var(--btn-success-bg);
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .btn-danger {
            background: var(--btn-danger-bg);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }
        
        .card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            animation: scaleIn 0.5s ease-out;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        
        .alert-success {
            background-color: var(--alert-success-bg);
            color: var(--alert-success-text);
            border: 1px solid var(--alert-success-border);
        }
        
        .alert-danger {
            background-color: var(--alert-danger-bg);
            color: var(--alert-danger-text);
            border: 1px solid var(--alert-danger-border);
        }
        
        .alert-warning {
            background-color: var(--alert-warning-bg);
            color: var(--alert-warning-text);
            border: 1px solid var(--alert-warning-border);
        }
        
        .table-container {
            overflow-x: auto;
            margin: 2rem 0;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border-color);
        }
        
        .table th,
        .table td {
            padding: 1.2rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        
        .table th {
            background: var(--table-header-bg);
            font-weight: 600;
            color: var(--text-color);
            position: relative;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            animation: slideInLeft 0.5s ease-out;
        }
        
        .table tbody tr:hover {
            background-color: var(--table-row-hover);
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .table tbody tr:nth-child(even) {
            animation-delay: 0.1s;
        }
        
        .table tbody tr:nth-child(odd) {
            animation-delay: 0.2s;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--form-border);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            background: var(--card-bg);
            color: var(--text-color);
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--form-focus);
            box-shadow: 0 0 0 3px var(--form-focus-shadow);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 25px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .badge:hover {
            transform: scale(1.05);
            animation: none;
        }
        
        .badge-success {
            background-color: var(--badge-success-bg);
            color: white;
        }
        
        .badge-warning {
            background-color: var(--badge-warning-bg);
            color: var(--badge-warning-text);
        }
        
        .badge-danger {
            background-color: var(--badge-danger-bg);
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6c757d;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .empty-state .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            animation: float 3s ease-in-out infinite;
        }
        
        /* Floating Action Button */
        .fab {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            z-index: 1000;
            animation: bounceIn 0.8s ease-out;
        }
        
        .fab:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
        }
        
        .fab:active {
            transform: scale(0.95);
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        /* Enhanced page header animations */
        .page-header {
            animation: slideInLeft 0.6s ease-out;
        }
        
        .page-header h1 {
            animation: fadeInUp 0.8s ease-out;
        }
        
        /* Footer Styles */
        .app-footer {
            background: var(--footer-bg);
            color: var(--footer-text);
            margin-top: auto;
            padding: 3rem 0 1rem 0;
            position: relative;
            width: 100%;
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
            color: var(--footer-text);
            font-size: 1.1rem;
        }
        
        .footer-section p {
            color: var(--footer-link);
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .footer-links a {
            color: var(--footer-link);
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0.25rem 0;
        }
        
        .footer-links a:hover {
            color: var(--footer-link-hover);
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
            color: var(--footer-text);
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
            color: var(--footer-link);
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
        
        /* PWA Install Banner */
        .pwa-install-banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem;
            display: none;
            align-items: center;
            justify-content: space-between;
            z-index: 1001;
            animation: slideInUp 0.5s ease-out;
        }
        
        .pwa-install-banner.show {
            display: flex;
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(100%);
            }
            to {
                transform: translateY(0);
            }
        }
        
        .pwa-banner-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .pwa-banner-buttons {
            display: flex;
            gap: 0.5rem;
        }
        
        .pwa-banner-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: var(--footer-text);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .pwa-banner-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
                padding: 0 1rem;
            }
            
            .nav {
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.5rem;
            }
            
            .nav a {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
                border-radius: 25px;
            }
            
            .user-menu {
                border-left: none;
                padding-left: 0;
                margin-left: 0;
                border-top: 1px solid rgba(255,255,255,0.3);
                padding-top: 1rem;
                width: 100%;
                justify-content: center;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
                padding: 0 1rem;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border-radius: 15px;
                box-shadow: var(--card-shadow);
            }
            
            .table {
                font-size: 0.85rem;
                min-width: 600px;
            }
            
            .table th,
            .table td {
                padding: 0.75rem 0.5rem;
                white-space: nowrap;
            }
            
            .actions {
                flex-direction: column;
                gap: 0.25rem;
                min-width: 120px;
            }
            
            .btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
                width: 100%;
            }
            
            .card {
                margin: 0 1rem 2rem 1rem;
                padding: 1.5rem;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .fab {
                bottom: 1rem;
                right: 1rem;
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
            
            /* Mobile-specific animations */
            .mobile-slide-up {
                animation: mobileSlideUp 0.4s ease-out;
            }
            
            @keyframes mobileSlideUp {
                from {
                    opacity: 0;
                    transform: translateY(50px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Touch-friendly spacing */
            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 1rem;
                font-size: 16px; /* Prevents zoom on iOS */
                border-radius: 12px;
            }
            
            /* Better mobile navigation */
            .nav {
                background: rgba(255, 255, 255, 0.1);
                border-radius: 15px;
                padding: 0.5rem;
                backdrop-filter: blur(10px);
            }
            
            /* Mobile footer adjustments */
            .footer-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                text-align: center;
                padding: 0 1rem;
            }
            
            .footer-controls {
                align-items: center;
            }
            
            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .footer-badges {
                justify-content: center;
            }
            
            /* PWA banner mobile adjustments */
            .pwa-install-banner {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .pwa-banner-content {
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .hero-text h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
            }
            
            .page-header {
                margin-bottom: 1rem;
            }
            
            .table th,
            .table td {
                padding: 0.5rem 0.25rem;
                font-size: 0.8rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <h1>📚 Library Management</h1>
            </div>
            
            <div class="nav">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">Books</a>
                <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
                <a href="{{ route('assignments.index') }}" class="{{ request()->routeIs('assignments.*') ? 'active' : '' }}">Assignments</a>
                <a href="{{ route('returns.index') }}" class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">Returns</a>
                
                <div class="user-menu">
                    <span>{{ Auth::guard('web')->user()->name }}</span>
                    <form method="POST" action="{{ route('web.logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>
            <button id="theme-toggle" style="position: absolute; top: 1rem; right: 1rem; background: var(--logout-btn-bg); backdrop-filter: blur(10px); border: 1px solid var(--logout-btn-border); border-radius: 50%; width: 40px; height: 40px; cursor: pointer; z-index: 1000; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem;">
                🌙
            </button>
        </div>
    </div>
    
    <main class="main-content">
        <div class="container page-transition">
            @if(session('success'))
                <div class="alert alert-success" style="animation: slideInLeft 0.5s ease-out;">
                    ✅ {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger" style="animation: slideInLeft 0.5s ease-out;">
                    ❌ {{ session('error') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger" style="animation: slideInLeft 0.5s ease-out;">
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin: 0.5rem 0 0 1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="app-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>📚 Library Management</h4>
                <p>Modern digital library solution for efficient book and student management.</p>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <div class="footer-links">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('books.index') }}">Books</a>
                    <a href="{{ route('students.index') }}">Students</a>
                    <a href="{{ route('assignments.index') }}">Assignments</a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Settings</h4>
                <div class="footer-controls">
                    <button id="footer-theme-toggle" class="theme-toggle-btn">
                        <span class="theme-icon">🌙</span>
                        <span class="theme-text">Dark Mode</span>
                    </button>
                    <button id="install-pwa" class="install-pwa-btn" style="display: none;">
                        <span>📱</span>
                        <span>Install App</span>
                    </button>
                    <div class="pwa-status">
                        <span id="pwa-status-text">Web App</span>
                        <span id="connection-status" class="connection-online">🟢 Online</span>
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
    
    @yield('scripts')
    
    <script>
        // Check for saved theme preference or respect OS preference
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        // Apply theme on page load
        if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
            document.body.classList.add('dark-mode');
            const headerToggle = document.getElementById('theme-toggle');
            if (headerToggle) headerToggle.textContent = '☀️';
            updateFooterThemeToggle(true);
        } else {
            const headerToggle = document.getElementById('theme-toggle');
            if (headerToggle) headerToggle.textContent = '🌙';
            updateFooterThemeToggle(false);
        }
        
        // Toggle theme function
        function toggleTheme() {
            const body = document.body;
            const themeToggle = document.getElementById('theme-toggle');
            const footerThemeToggle = document.getElementById('footer-theme-toggle');
            
            if (body.classList.contains('dark-mode')) {
                body.classList.remove('dark-mode');
                if (themeToggle) themeToggle.textContent = '🌙';
                updateFooterThemeToggle(false);
                localStorage.setItem('theme', 'light');
            } else {
                body.classList.add('dark-mode');
                if (themeToggle) themeToggle.textContent = '☀️';
                updateFooterThemeToggle(true);
                localStorage.setItem('theme', 'dark');
            }
        }
        
        // Update footer theme toggle display
        function updateFooterThemeToggle(isDarkMode) {
            const footerToggle = document.getElementById('footer-theme-toggle');
            if (footerToggle) {
                const themeIcon = footerToggle.querySelector('.theme-icon');
                const themeText = footerToggle.querySelector('.theme-text');
                
                if (themeIcon && themeText) {
                    if (isDarkMode) {
                        themeIcon.textContent = '☀️';
                        themeText.textContent = 'Light Mode';
                    } else {
                        themeIcon.textContent = '🌙';
                        themeText.textContent = 'Dark Mode';
                    }
                }
            }
        }
        
        // Add event listeners safely
        function setupThemeToggleListeners() {
            const headerToggle = document.getElementById('theme-toggle');
            const footerToggle = document.getElementById('footer-theme-toggle');
            
            if (headerToggle) {
                headerToggle.addEventListener('click', toggleTheme);
            }
            
            if (footerToggle) {
                footerToggle.addEventListener('click', toggleTheme);
            }
        }
        
        // Enhanced UI interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Setup theme toggle listeners
            setupThemeToggleListeners();
            // Add loading states to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                if (button.type === 'submit') {
                    button.addEventListener('click', function() {
                        const originalText = this.innerHTML;
                        this.innerHTML = '<span class="loading-spinner"></span> Processing...';
                        this.disabled = true;
                        
                        // Re-enable after form submission (fallback)
                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.disabled = false;
                        }, 3000);
                    });
                }
            });
            
            // Add ripple effect to buttons
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
            
            // Smooth scroll for anchor links
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            anchorLinks.forEach(link => {
                link.addEventListener('click', function(e) {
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
            
            // Add stagger animation to table rows
            const tableRows = document.querySelectorAll('.table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.animationDelay = (index * 0.1) + 's';
            });
            
            // Add hover effects to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // PWA Installation and Service Worker
            let deferredPrompt;
            const installButton = document.getElementById('install-pwa');
            const pwaStatusText = document.getElementById('pwa-status-text');
            const connectionStatus = document.getElementById('connection-status');
            
            // Register Service Worker
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then((registration) => {
                            console.log('SW registered: ', registration);
                            pwaStatusText.textContent = 'PWA Ready';
                        })
                        .catch((registrationError) => {
                            console.log('SW registration failed: ', registrationError);
                            pwaStatusText.textContent = 'Web App';
                        });
                });
            }
            
            // PWA Install Prompt
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                installButton.style.display = 'flex';
                
                // Show install banner
                showInstallBanner();
            });
            
            installButton.addEventListener('click', async () => {
                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    const { outcome } = await deferredPrompt.userChoice;
                    console.log(`User response to the install prompt: ${outcome}`);
                    deferredPrompt = null;
                    installButton.style.display = 'none';
                    hideInstallBanner();
                }
            });
            
            // Check if app is installed
            window.addEventListener('appinstalled', () => {
                console.log('PWA was installed');
                pwaStatusText.textContent = 'App Installed';
                installButton.style.display = 'none';
                hideInstallBanner();
            });
            
            // Connection status
            function updateConnectionStatus() {
                if (navigator.onLine) {
                    connectionStatus.textContent = '🟢 Online';
                    connectionStatus.className = 'connection-online';
                } else {
                    connectionStatus.textContent = '🔴 Offline';
                    connectionStatus.className = 'connection-offline';
                }
            }
            
            window.addEventListener('online', updateConnectionStatus);
            window.addEventListener('offline', updateConnectionStatus);
            updateConnectionStatus();
            
            // Install banner functions
            function showInstallBanner() {
                if (!document.querySelector('.pwa-install-banner')) {
                    const banner = document.createElement('div');
                    banner.className = 'pwa-install-banner';
                    banner.innerHTML = `
                        <div class="pwa-banner-content">
                            <span>📱</span>
                            <div>
                                <strong>Install Library Management App</strong>
                                <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">Get quick access and offline functionality</p>
                            </div>
                        </div>
                        <div class="pwa-banner-buttons">
                            <button class="pwa-banner-btn" onclick="installPWA()">Install</button>
                            <button class="pwa-banner-btn" onclick="hideInstallBanner()">Later</button>
                        </div>
                    `;
                    document.body.appendChild(banner);
                    setTimeout(() => banner.classList.add('show'), 100);
                }
            }
            
            function hideInstallBanner() {
                const banner = document.querySelector('.pwa-install-banner');
                if (banner) {
                    banner.classList.remove('show');
                    setTimeout(() => banner.remove(), 300);
                }
            }
            
            window.installPWA = function() {
                if (deferredPrompt) {
                    installButton.click();
                }
            };
            
            window.hideInstallBanner = hideInstallBanner;
            
            // Initialize footer theme toggle
            updateFooterThemeToggle(document.body.classList.contains('dark-mode'));
            
            // Initialize push notifications
            initializePushNotifications();
            
            // Check for due books periodically
            setInterval(checkDueBooks, 60000); // Check every minute
            
            // Initialize offline storage
            if (window.offlineStorage) {
                // Setup form persistence
                setupFormPersistence();
                
                // Sync pending forms when online
                if (navigator.onLine) {
                    syncPendingForms();
                }
            }
        });
        
        // Push Notifications Setup
        async function initializePushNotifications() {
            if ('Notification' in window && 'serviceWorker' in navigator) {
                // Request notification permission
                if (Notification.permission === 'default') {
                    const permission = await Notification.requestPermission();
                    console.log('Notification permission:', permission);
                }
                
                // Subscribe to push notifications if permission granted
                if (Notification.permission === 'granted') {
                    try {
                        const registration = await navigator.serviceWorker.ready;
                        const subscription = await registration.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: urlBase64ToUint8Array('YOUR_VAPID_PUBLIC_KEY_HERE') // Replace with actual VAPID key
                        });
                        
                        // Send subscription to server
                        await fetch('/api/notifications/subscribe', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                            },
                            body: JSON.stringify(subscription)
                        });
                        
                        console.log('Push notification subscription successful');
                    } catch (error) {
                        console.error('Push notification subscription failed:', error);
                    }
                }
            }
        }
        
        // Check for due books and show notifications
        async function checkDueBooks() {
            try {
                const response = await fetch('/api/notifications/due-books');
                const data = await response.json();
                
                if (data.success && data.notifications.length > 0) {
                    // Show local notifications for due books
                    data.notifications.forEach(notification => {
                        showLocalNotification(notification.title, notification.body, {
                            type: notification.type,
                            assignment_id: notification.assignment_id
                        });
                    });
                }
            } catch (error) {
                console.error('Failed to check due books:', error);
            }
        }
        
        // Show local notification
        function showLocalNotification(title, body, data = {}) {
            if (Notification.permission === 'granted') {
                const notification = new Notification(title, {
                    body,
                    icon: '/icons/icon-192x192.png',
                    badge: '/icons/icon-72x72.png',
                    data,
                    requireInteraction: true
                });
                
                notification.onclick = function() {
                    window.focus();
                    if (data.assignment_id) {
                        window.location.href = '/assignments';
                    } else {
                        window.location.href = '/dashboard';
                    }
                    notification.close();
                };
                
                // Auto-close after 10 seconds
                setTimeout(() => notification.close(), 10000);
            } else {
                // Fallback to in-app notification
                showInAppNotification(title, body, data.type || 'info');
            }
        }
        
        // Show in-app notification
        function showInAppNotification(title, body, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `mobile-notification ${type}`;
            notification.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <strong>${title}</strong>
                        <p style="margin: 0.5rem 0 0 0; color: var(--text-color); opacity: 0.8;">${body}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-color);">×</button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }
        
        // Setup form persistence for offline use
        function setupFormPersistence() {
            const forms = document.querySelectorAll('form');
            
            forms.forEach(form => {
                const formId = form.action + form.method;
                
                // Load saved draft
                loadFormDraft(form, formId);
                
                // Save draft on input
                form.addEventListener('input', debounce(() => {
                    saveFormDraft(form, formId);
                }, 1000));
                
                // Handle offline submission
                form.addEventListener('submit', async (e) => {
                    if (!navigator.onLine) {
                        e.preventDefault();
                        await handleOfflineSubmission(form);
                    }
                });
            });
        }
        
        // Load form draft from storage
        async function loadFormDraft(form, formId) {
            try {
                const draft = await window.offlineStorage.loadDraft(formId);
                if (draft) {
                    Object.keys(draft.data).forEach(name => {
                        const input = form.querySelector(`[name="${name}"]`);
                        if (input) {
                            input.value = draft.data[name];
                        }
                    });
                    
                    // Show draft indicator
                    showDraftIndicator(form);
                }
            } catch (error) {
                console.error('Failed to load form draft:', error);
            }
        }
        
        // Save form draft to storage
        async function saveFormDraft(form, formId) {
            try {
                const formData = new FormData(form);
                const data = {};
                
                for (let [key, value] of formData.entries()) {
                    data[key] = value;
                }
                
                await window.offlineStorage.saveDraft(formId, data);
                showDraftIndicator(form);
            } catch (error) {
                console.error('Failed to save form draft:', error);
            }
        }
        
        // Show draft indicator
        function showDraftIndicator(form) {
            let indicator = form.querySelector('.draft-indicator');
            if (!indicator) {
                indicator = document.createElement('div');
                indicator.className = 'draft-indicator';
                indicator.innerHTML = '💾 Draft saved';
                indicator.style.cssText = `
                    position: absolute;
                    top: -30px;
                    right: 0;
                    background: var(--alert-success-bg);
                    color: var(--alert-success-text);
                    padding: 0.25rem 0.75rem;
                    border-radius: 15px;
                    font-size: 0.8rem;
                    opacity: 0;
                    transition: opacity 0.3s ease;
                `;
                form.style.position = 'relative';
                form.appendChild(indicator);
            }
            
            indicator.style.opacity = '1';
            setTimeout(() => {
                indicator.style.opacity = '0';
            }, 2000);
        }
        
        // Handle offline form submission
        async function handleOfflineSubmission(form) {
            try {
                const formData = new FormData(form);
                const data = {};
                
                for (let [key, value] of formData.entries()) {
                    data[key] = value;
                }
                
                await window.offlineStorage.storeFormData(
                    form.action.split('/').pop(), // form type
                    data,
                    form.action,
                    form.method.toUpperCase()
                );
                
                showInAppNotification(
                    '📤 Saved for Later',
                    'Your form will be submitted when you\'re back online',
                    'success'
                );
                
                // Clear the form
                form.reset();
                
                // Delete draft
                const formId = form.action + form.method;
                await window.offlineStorage.deleteDraft(formId);
                
            } catch (error) {
                console.error('Failed to store offline form:', error);
                showInAppNotification(
                    '❌ Save Failed',
                    'Unable to save form for offline submission',
                    'error'
                );
            }
        }
        
        // Sync pending forms when back online
        async function syncPendingForms() {
            try {
                const pendingForms = await window.offlineStorage.getPendingForms();
                
                for (const form of pendingForms) {
                    try {
                        const response = await fetch(form.url, {
                            method: form.method,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                            },
                            body: JSON.stringify(form.data)
                        });
                        
                        if (response.ok) {
                            await window.offlineStorage.markFormSynced(form.id);
                            showInAppNotification(
                                '✅ Synced',
                                `${form.type} form submitted successfully`,
                                'success'
                            );
                        }
                    } catch (error) {
                        console.error('Failed to sync form:', error);
                    }
                }
            } catch (error) {
                console.error('Failed to sync pending forms:', error);
            }
        }
        
        // Utility functions
        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding)
                .replace(/\-/g, '+')
                .replace(/_/g, '/');
            
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }
        
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
            
            // Add mobile-specific enhancements
            if (window.innerWidth <= 768) {
                // Add mobile slide-up animation to cards
                const cards = document.querySelectorAll('.card');
                cards.forEach(card => {
                    card.classList.add('mobile-slide-up');
                });
                
                // Improve touch interactions
                document.addEventListener('touchstart', function() {}, { passive: true });
                
                // Add pull-to-refresh hint
                let startY = 0;
                document.addEventListener('touchstart', (e) => {
                    startY = e.touches[0].pageY;
                });
                
                document.addEventListener('touchmove', (e) => {
                    const currentY = e.touches[0].pageY;
                    if (startY < currentY && window.scrollY === 0) {
                        // Add visual feedback for pull-to-refresh
                        document.body.style.transform = `translateY(${Math.min((currentY - startY) / 3, 50)}px)`;
                    }
                });
                
                document.addEventListener('touchend', () => {
                    document.body.style.transform = '';
                });
            }
        });
    </script>
    
    <style>
        /* Ripple effect */
        .btn {
            position: relative;
            overflow: hidden;
        }
        
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        /* Enhanced form animations */
        .form-group input:focus + label,
        .form-group select:focus + label,
        .form-group textarea:focus + label {
            color: var(--form-focus);
            transform: translateY(-2px);
        }
        
        /* Notification animations */
        .alert {
            position: relative;
            overflow: hidden;
        }
        
        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 2s infinite;
        }
        
        /* Progress bar for loading states */
        .progress-bar {
            width: 100%;
            height: 4px;
            background: #f0f0f0;
            border-radius: 2px;
            overflow: hidden;
            margin: 1rem 0;
        }
        
        .progress-bar::before {
            content: '';
            display: block;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            animation: progress 2s ease-in-out infinite;
        }
        
        @keyframes progress {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }
        
        /* Mobile Gesture Styles */
        .swipe-actions {
            position: absolute;
            top: 0;
            bottom: 0;
            display: none;
            align-items: center;
            z-index: 10;
            gap: 0.5rem;
            padding: 0 1rem;
        }
        
        .swipe-action {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: none;
            color: white;
            font-size: 0.7rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .swipe-action span:first-child {
            font-size: 1.2rem;
            margin-bottom: 0.2rem;
        }
        
        .edit-action {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .delete-action {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        
        .assign-action {
            background: linear-gradient(135deg, #27ae60, #229954);
        }
        
        .info-action {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }
        
        .swipe-action:hover {
            transform: scale(1.1);
        }
        
        /* Context Menu */
        .context-menu {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            padding: 0.5rem;
            z-index: 1000;
            animation: contextMenuAppear 0.2s ease-out;
            border: 1px solid var(--border-color);
        }
        
        @keyframes contextMenuAppear {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.8);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }
        
        .context-menu-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--text-color);
            white-space: nowrap;
        }
        
        .context-menu-item:hover {
            background: var(--table-row-hover);
            transform: translateX(5px);
        }
        
        .context-menu-item span:first-child {
            font-size: 1.1rem;
        }
        
        /* Pull to Refresh */
        .pull-refresh-indicator {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--card-bg);
            padding: 1rem 1.5rem;
            border-radius: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 1000;
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }
        
        .refresh-spinner {
            width: 20px;
            height: 20px;
            border: 2px solid var(--border-color);
            border-top: 2px solid var(--form-focus);
            border-radius: 50%;
            transition: transform 0.3s ease;
        }
        
        .refresh-text {
            font-size: 0.9rem;
            color: var(--text-color);
            font-weight: 500;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Touch feedback */
        .touch-feedback {
            position: relative;
            overflow: hidden;
        }
        
        .touch-feedback::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: translate(-50%, -50%);
            transition: width 0.3s ease, height 0.3s ease;
        }
        
        .touch-feedback.active::after {
            width: 100px;
            height: 100px;
        }
        
        /* Enhanced table row interactions */
        .table tbody tr {
            position: relative;
            cursor: pointer;
        }
        
        .table tbody tr.swiping {
            z-index: 10;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Notification styles for mobile */
        .mobile-notification {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
            background: var(--card-bg);
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            animation: slideInUp 0.3s ease-out;
            border-left: 4px solid var(--form-focus);
        }
        
        .mobile-notification.success {
            border-left-color: #27ae60;
        }
        
        .mobile-notification.error {
            border-left-color: #e74c3c;
        }
        
        .mobile-notification.warning {
            border-left-color: #f39c12;
        }
        
        /* Haptic feedback simulation */
        .haptic-light {
            animation: hapticLight 0.1s ease-out;
        }
        
        .haptic-medium {
            animation: hapticMedium 0.2s ease-out;
        }
        
        .haptic-heavy {
            animation: hapticHeavy 0.3s ease-out;
        }
        
        @keyframes hapticLight {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        @keyframes hapticMedium {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.03); }
            75% { transform: scale(0.98); }
        }
        
        @keyframes hapticHeavy {
            0%, 100% { transform: scale(1); }
            20% { transform: scale(1.05); }
            40% { transform: scale(0.95); }
            60% { transform: scale(1.02); }
            80% { transform: scale(0.98); }
        }
    </style>
    
    <!-- Include JavaScript files -->
    <script src="/js/offline-storage.js"></script>
    <script src="/js/mobile-gestures.js"></script>
</body>
</html>
