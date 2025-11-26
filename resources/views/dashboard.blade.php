@extends('layout')

@section('title', 'Library Management - Dashboard')

@section('styles')
<style>
    .welcome-card {
        background: var(--card-bg);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border-color);
        animation: fadeInUp 0.6s ease-out;
    }
    
    .welcome-card h2 {
        color: var(--form-focus);
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
    }
    
    .welcome-card p {
        color: var(--text-color);
        opacity: 0.8;
        line-height: 1.6;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: var(--card-bg);
        border-radius: 15px;
        padding: 2rem;
        box-shadow: var(--card-shadow);
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, var(--form-focus) 0%, var(--btn-success-bg) 100%);
    }
    
    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .stat-card:nth-child(1) { 
        animation-delay: 0.1s; 
    }
    .stat-card:nth-child(2) { 
        animation-delay: 0.2s; 
    }
    .stat-card:nth-child(3) { 
        animation-delay: 0.3s; 
    }
    .stat-card:nth-child(4) { 
        animation-delay: 0.4s; 
    }
    
    .stat-card .icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
        animation: float 3s ease-in-out infinite;
    }
    
    .stat-card h3 {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        color: var(--form-focus);
        font-weight: 700;
    }
    
    .stat-card p {
        color: var(--text-color);
        font-size: 0.95rem;
        font-weight: 500;
        opacity: 0.8;
    }
    
    .api-info {
        background: var(--card-bg);
        border-radius: 15px;
        padding: 2rem;
        box-shadow: var(--card-shadow);
        border: 1px solid var(--border-color);
        animation: fadeInUp 0.8s ease-out;
    }
    
    .api-info h3 {
        color: var(--text-color);
        margin-bottom: 1.5rem;
        font-size: 1.4rem;
    }
    
    .quick-actions-grid {
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
        gap: 1.5rem; 
        margin-bottom: 2rem;
    }
    
    .action-card {
        background: var(--card-bg); 
        padding: 1.5rem; 
        border-radius: 12px; 
        border-left: 4px solid var(--form-focus);
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }
    
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .action-card.books {
        border-left-color: var(--form-focus);
    }
    
    .action-card.students {
        border-left-color: var(--btn-success-bg);
    }
    
    .action-card.assignments {
        border-left-color: #fd7e14;
    }
    
    .action-card.returns {
        border-left-color: var(--btn-danger-bg);
    }
    
    .action-card h4 {
        margin-bottom: 1rem;
        font-size: 1.1rem;
        font-weight: 600;
    }
    
    .action-card.books h4 {
        color: var(--form-focus);
    }
    
    .action-card.students h4 {
        color: var(--btn-success-bg);
    }
    
    .action-card.assignments h4 {
        color: #fd7e14;
    }
    
    .action-card.returns h4 {
        color: var(--btn-danger-bg);
    }
    
    .action-card p {
        color: var(--text-color); 
        margin-bottom: 1rem; 
        font-size: 0.9rem;
        opacity: 0.8;
        line-height: 1.5;
    }
    
    .action-buttons {
        display: flex; 
        gap: 0.5rem; 
        flex-wrap: wrap;
    }
    
    .api-endpoints {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1rem;
    }
    
    .endpoint {
        background: var(--table-header-bg);
        padding: 1rem;
        border-radius: 8px;
        border-left: 4px solid var(--form-focus);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }
    
    .endpoint:hover {
        transform: translateX(5px);
        box-shadow: var(--card-shadow);
    }
    
    .endpoint-method {
        font-weight: bold;
        color: var(--form-focus);
        font-size: 0.8rem;
        background: rgba(102, 126, 234, 0.1);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 0.5rem;
    }
    
    .endpoint-path {
        font-family: 'Courier New', monospace;
        color: var(--text-color);
        margin: 0.25rem 0;
        font-weight: 600;
        background: var(--card-bg);
        padding: 0.5rem;
        border-radius: 4px;
        border: 1px solid var(--border-color);
    }
    
    .endpoint-desc {
        color: var(--text-color);
        font-size: 0.85rem;
        opacity: 0.8;
        margin-top: 0.5rem;
    }
    
    .api-note {
        margin-top: 1.5rem; 
        padding: 1.5rem; 
        background: rgba(102, 126, 234, 0.1);
        border-radius: 8px;
        border: 1px solid rgba(102, 126, 234, 0.2);
    }
    
    .api-note strong {
        color: var(--text-color);
        font-weight: 600;
    }
    
    .api-note code {
        background: var(--card-bg);
        color: var(--form-focus);
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
        border: 1px solid var(--border-color);
    }
    
    /* Floating animation for stat icons */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    /* Responsive improvements */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
        
        .api-endpoints {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            justify-content: center;
        }
        
        .stat-card h3 {
            font-size: 2rem;
        }
        
        .stat-card .icon {
            font-size: 2.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>📊 Dashboard</h1>
</div>

<div class="welcome-card">
    <h2>Welcome, {{ $librarian->name }}! 👋</h2>
    <p>Manage your library efficiently with our comprehensive digital system. View real-time statistics below and quickly access all management features through the interface or API endpoints.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <span class="icon">📚</span>
        <h3>{{ $totalBooks }}</h3>
        <p>Total Books</p>
    </div>
    
    <div class="stat-card">
        <span class="icon">🎓</span>
        <h3>{{ $totalStudents }}</h3>
        <p>Registered Students</p>
    </div>
    
    <div class="stat-card">
        <span class="icon">📖</span>
        <h3>{{ $activeAssignments }}</h3>
        <p>Books Currently Borrowed</p>
    </div>
    
    <div class="stat-card">
        <span class="icon">✅</span>
        <h3>{{ $availableBooks }}</h3>
        <p>Available Book Copies</p>
    </div>
</div>

<div class="api-info">
    <h3>🚀 Quick Actions - Web Interface</h3>
    <div class="quick-actions-grid">
        <div class="action-card books">
            <h4>📚 Books Management</h4>
            <p>Manage your library's book collection, add new titles, update information, and track availability.</p>
            <div class="action-buttons">
                <a href="{{ route('books.index') }}" class="btn btn-primary btn-sm">View Books</a>
                <a href="{{ route('books.create') }}" class="btn btn-secondary btn-sm">Add New Book</a>
            </div>
        </div>
        
        <div class="action-card students">
            <h4>🎓 Students Management</h4>
            <p>Register new students, update profiles, and manage student accounts for library access.</p>
            <div class="action-buttons">
                <a href="{{ route('students.index') }}" class="btn btn-success btn-sm">View Students</a>
                <a href="{{ route('students.create') }}" class="btn btn-secondary btn-sm">Register Student</a>
            </div>
        </div>
        
        <div class="action-card assignments">
            <h4>📋 Book Assignments</h4>
            <p>Assign books to students, track due dates, and manage active borrowing records.</p>
            <div class="action-buttons">
                <a href="{{ route('assignments.index') }}" class="btn btn-sm" style="background: #fd7e14; color: white;">View Assignments</a>
                <a href="{{ route('assignments.create') }}" class="btn btn-secondary btn-sm">Assign Book</a>
            </div>
        </div>
        
        <div class="action-card returns">
            <h4>📚⬅️ Book Returns</h4>
            <p>Process book returns from students, update availability, and manage return records.</p>
            <div class="action-buttons">
                <a href="{{ route('returns.index') }}" class="btn btn-danger btn-sm">Process Returns</a>
            </div>
        </div>
    </div>
    
    <h3>🔗 RESTful API Endpoints</h3>
    <p style="color: var(--text-color); opacity: 0.8; margin-bottom: 1.5rem; font-size: 0.95rem;">
        <strong>Base URL:</strong> <code style="background: var(--table-header-bg); padding: 0.25rem 0.5rem; border-radius: 4px; font-family: monospace; border: 1px solid var(--border-color);">http://localhost:8000/api</code>
    </p>
    
    <div class="api-endpoints">
        <div class="endpoint">
            <div class="endpoint-method">POST</div>
            <div class="endpoint-path">/login</div>
            <div class="endpoint-desc">Authenticate and get access token</div>
        </div>
        
        <div class="endpoint">
            <div class="endpoint-method">GET</div>
            <div class="endpoint-path">/books</div>
            <div class="endpoint-desc">Retrieve all books in library</div>
        </div>
        
        <div class="endpoint">
            <div class="endpoint-method">POST</div>
            <div class="endpoint-path">/books</div>
            <div class="endpoint-desc">Add new book to collection</div>
        </div>
        
        <div class="endpoint">
            <div class="endpoint-method">PUT</div>
            <div class="endpoint-path">/books/{id}</div>
            <div class="endpoint-desc">Update existing book details</div>
        </div>
        
        <div class="endpoint">
            <div class="endpoint-method">DELETE</div>
            <div class="endpoint-path">/books/{id}</div>
            <div class="endpoint-desc">Remove book from library</div>
        </div>
        
        <div class="endpoint">
            <div class="endpoint-method">POST</div>
            <div class="endpoint-path">/students</div>
            <div class="endpoint-desc">Register new student account</div>
        </div>
        
        <div class="endpoint">
            <div class="endpoint-method">POST</div>
            <div class="endpoint-path">/assign-book</div>
            <div class="endpoint-desc">Assign book to student</div>
        </div>
        
        <div class="endpoint">
            <div class="endpoint-method">POST</div>
            <div class="endpoint-path">/return-book</div>
            <div class="endpoint-desc">Process book return</div>
        </div>
    </div>
    
    <div class="api-note">
        <strong>🔐 Authentication Required:</strong> All API endpoints (except <code>/login</code>) require authentication. 
        Include the <code>Authorization: Bearer {token}</code> header in your requests.
        <br><br>
        <strong>📖 Complete Documentation:</strong> Check the <code>API_USAGE_GUIDE.md</code> file for detailed documentation, examples, and integration guides.
        <br><br>
        <strong>🔧 Testing:</strong> Use the provided <code>test_api.php</code> and <code>comprehensive_test.php</code> files to test all endpoints.
    </div>
</div>
@endsection