<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Users Management | K-Movies</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #e50914; --sidebar-bg: #1a1a1a; --main-bg: #141414; --card-bg: #1f1f1f; --text-color: #e0e0e0; }
        body { background-color: var(--main-bg); color: var(--text-color); font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .sidebar { min-height: 100vh; background-color: var(--sidebar-bg); border-right: 1px solid #333; position: fixed; top: 0; left: 0; width: 260px; z-index: 1000; }
        .brand-logo { font-size: 1.8rem; font-weight: 700; color: var(--primary-color); text-decoration: none; display: block; text-align: center; padding: 30px 0; }
        .brand-logo span { color: #fff; }
        .nav-link { color: #b3b3b3; padding: 12px 25px; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-link:hover, .nav-link.active { color: #fff; background: rgba(255, 255, 255, 0.05); border-left-color: var(--primary-color); }
        .main-content { margin-left: 260px; padding: 50px; height: 100vh; display: flex; align-items: center; justify-content: center; }
        
        /* Coming Soon Style */
        .coming-soon-card { text-align: center; max-width: 600px; }
        .icon-box { font-size: 5rem; color: #333; margin-bottom: 20px; animation: float 3s ease-in-out infinite; }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="/" class="brand-logo">🎬 <span>K-Movies</span></a>
        <nav class="nav flex-column mt-4">
            <a href="{{ route('dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
            <a href="/" class="nav-link"><i class="fas fa-globe me-2"></i> Visit Website</a>
            <a href="{{ route('admin.users') }}" class="nav-link active"><i class="fas fa-users me-2"></i> Users</a>
            <a href="{{ route('admin.settings') }}" class="nav-link"><i class="fas fa-cog me-2"></i> Settings</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="coming-soon-card">
            <div class="icon-box">
                <i class="fas fa-user-astronaut text-warning"></i>
            </div>
            <h1 class="fw-bold display-5">User Management</h1>
            <h3 class="text-primary fw-bold">COMING SOON</h3>
            <p class="text-secondary mt-3 lead">
                We are working hard to build a powerful user management system. <br>
                You will be able to manage roles, permissions, and subscriptions here.
            </p>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light mt-4 rounded-pill px-4">Go Back Dashboard</a>
        </div>
    </div>

</body>
</html>