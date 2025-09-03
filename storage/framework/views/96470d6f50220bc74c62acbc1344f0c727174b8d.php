<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management - Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 1.5rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .welcome-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .welcome-card h2 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #667eea;
        }
        
        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .api-info {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .api-info h3 {
            color: #333;
            margin-bottom: 1rem;
        }
        
        .api-endpoints {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }
        
        .endpoint {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 6px;
            border-left: 4px solid #667eea;
        }
        
        .endpoint-method {
            font-weight: bold;
            color: #667eea;
            font-size: 0.8rem;
        }
        
        .endpoint-path {
            font-family: monospace;
            color: #333;
            margin: 0.25rem 0;
        }
        
        .endpoint-desc {
            color: #666;
            font-size: 0.85rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .api-endpoints {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>📚 Library Management Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <?php echo e($librarian->name); ?>!</span>
                <form method="POST" action="<?php echo e(route('web.logout')); ?>" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        
        <div class="welcome-card">
            <h2>Welcome to Library Management System</h2>
            <p>Manage your library efficiently with our comprehensive system. View statistics below and use the API endpoints to manage books, students, and assignments.</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📚</div>
                <h3><?php echo e($totalBooks); ?></h3>
                <p>Total Books</p>
            </div>
            
            <div class="stat-card">
                <div class="icon">🎓</div>
                <h3><?php echo e($totalStudents); ?></h3>
                <p>Registered Students</p>
            </div>
            
            <div class="stat-card">
                <div class="icon">📖</div>
                <h3><?php echo e($activeAssignments); ?></h3>
                <p>Books Currently Borrowed</p>
            </div>
            
            <div class="stat-card">
                <div class="icon">✅</div>
                <h3><?php echo e($availableBooks); ?></h3>
                <p>Available Book Copies</p>
            </div>
        </div>
        
        <div class="api-info">
            <h3>�️ Web Interface - Quick Actions</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #667eea;">
                    <h4 style="color: #667eea; margin-bottom: 1rem;">📚 Books Management</h4>
                    <p style="color: #666; margin-bottom: 1rem; font-size: 0.9rem;">Manage your library's book collection</p>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-primary btn-sm">View Books</a>
                        <a href="<?php echo e(route('books.create')); ?>" class="btn btn-secondary btn-sm">Add Book</a>
                    </div>
                </div>
                
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #28a745;">
                    <h4 style="color: #28a745; margin-bottom: 1rem;">🎓 Students Management</h4>
                    <p style="color: #666; margin-bottom: 1rem; font-size: 0.9rem;">Register and manage student accounts</p>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <a href="<?php echo e(route('students.index')); ?>" class="btn btn-success btn-sm">View Students</a>
                        <a href="<?php echo e(route('students.create')); ?>" class="btn btn-secondary btn-sm">Add Student</a>
                    </div>
                </div>
                
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #fd7e14;">
                    <h4 style="color: #fd7e14; margin-bottom: 1rem;">📋 Book Assignments</h4>
                    <p style="color: #666; margin-bottom: 1rem; font-size: 0.9rem;">Assign books to students</p>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <a href="<?php echo e(route('assignments.index')); ?>" class="btn" style="background: #fd7e14; color: white; font-size: 0.8rem; padding: 0.5rem 1rem;">View Assignments</a>
                        <a href="<?php echo e(route('assignments.create')); ?>" class="btn btn-secondary btn-sm">Assign Book</a>
                    </div>
                </div>
                
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #dc3545;">
                    <h4 style="color: #dc3545; margin-bottom: 1rem;">📚⬅️ Book Returns</h4>
                    <p style="color: #666; margin-bottom: 1rem; font-size: 0.9rem;">Process book returns from students</p>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <a href="<?php echo e(route('returns.index')); ?>" class="btn btn-danger btn-sm">Process Returns</a>
                    </div>
                </div>
            </div>
            
            <h3>�🔗 API Endpoints (Base URL: http://localhost:8000/api)</h3>
            <div class="api-endpoints">
                <div class="endpoint">
                    <div class="endpoint-method">POST</div>
                    <div class="endpoint-path">/login</div>
                    <div class="endpoint-desc">Login and get authentication token</div>
                </div>
                
                <div class="endpoint">
                    <div class="endpoint-method">GET</div>
                    <div class="endpoint-path">/books</div>
                    <div class="endpoint-desc">List all books in the library</div>
                </div>
                
                <div class="endpoint">
                    <div class="endpoint-method">POST</div>
                    <div class="endpoint-path">/books</div>
                    <div class="endpoint-desc">Add a new book to the library</div>
                </div>
                
                <div class="endpoint">
                    <div class="endpoint-method">PUT</div>
                    <div class="endpoint-path">/books/{id}</div>
                    <div class="endpoint-desc">Update existing book information</div>
                </div>
                
                <div class="endpoint">
                    <div class="endpoint-method">DELETE</div>
                    <div class="endpoint-path">/books/{id}</div>
                    <div class="endpoint-desc">Remove a book from the library</div>
                </div>
                
                <div class="endpoint">
                    <div class="endpoint-method">POST</div>
                    <div class="endpoint-path">/students</div>
                    <div class="endpoint-desc">Register a new student</div>
                </div>
                
                <div class="endpoint">
                    <div class="endpoint-method">POST</div>
                    <div class="endpoint-path">/assign-book</div>
                    <div class="endpoint-desc">Assign a book to a student</div>
                </div>
                
                <div class="endpoint">
                    <div class="endpoint-method">POST</div>
                    <div class="endpoint-path">/return-book</div>
                    <div class="endpoint-desc">Process book return from student</div>
                </div>
            </div>
            
            <div style="margin-top: 1.5rem; padding: 1rem; background-color: #e7f3ff; border-radius: 6px;">
                <strong>📝 Note:</strong> All API endpoints (except /login) require authentication. 
                Use the <code>Authorization: Bearer {token}</code> header with requests.
                <br><br>
                <strong>📖 Documentation:</strong> Check the <code>API_USAGE_GUIDE.md</code> file for detailed API documentation and examples.
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\addy\Downloads\library-management-api\resources\views/dashboard.blade.php ENDPATH**/ ?>