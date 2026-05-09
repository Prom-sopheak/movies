<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Settings | K-Movies</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #e50914; --sidebar-bg: #1a1a1a; --main-bg: #141414; --card-bg: #1f1f1f; --text-color: #e0e0e0; }
        body { background-color: var(--main-bg); color: var(--text-color); font-family: 'Poppins', sans-serif; }
        .sidebar { min-height: 100vh; background-color: var(--sidebar-bg); border-right: 1px solid #333; position: fixed; top: 0; left: 0; width: 260px; z-index: 1000; }
        .brand-logo { font-size: 1.8rem; font-weight: 700; color: var(--primary-color); text-decoration: none; display: block; text-align: center; padding: 30px 0; }
        .brand-logo span { color: #fff; }
        .nav-link { color: #b3b3b3; padding: 12px 25px; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-link:hover, .nav-link.active { color: #fff; background: rgba(255, 255, 255, 0.05); border-left-color: var(--primary-color); }
        .main-content { margin-left: 260px; padding: 30px; }
        
        /* Settings Card */
        .settings-card { background-color: var(--card-bg); border: 1px solid #333; border-radius: 12px; padding: 30px; margin-bottom: 20px; }
        .form-control { background-color: #2a2a2a; border: 1px solid #444; color: #fff; }
        .form-control:focus { background-color: #2a2a2a; color: #fff; border-color: var(--primary-color); box-shadow: none; }
        .form-label { color: #bbb; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="/" class="brand-logo">🎬 <span>K-Movies</span></a>
        <nav class="nav flex-column mt-4">
            <a href="{{ route('dashboard') }}" class="nav-link"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
            <a href="/" class="nav-link"><i class="fas fa-globe me-2"></i> Visit Website</a>
            <a href="{{ route('admin.users') }}" class="nav-link"><i class="fas fa-users me-2"></i> Users</a>
            <a href="{{ route('admin.settings') }}" class="nav-link active"><i class="fas fa-cog me-2"></i> Settings</a>
        </nav>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4">⚙️ Settings</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="settings-card">
                    <h5 class="fw-bold border-bottom border-secondary pb-3 mb-3">👤 Profile Information</h5>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->name }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                        </div>
                        <button class="btn btn-primary btn-sm">Save Changes</button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="settings-card">
                    <h5 class="fw-bold border-bottom border-secondary pb-3 mb-3">🔒 Security</h5>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control">
                        </div>
                        <button class="btn btn-warning btn-sm text-dark fw-bold">Update Password</button>
                    </form>
                </div>
            </div>

            <div class="col-12">
                <div class="settings-card">
                    <h5 class="fw-bold border-bottom border-secondary pb-3 mb-3">🛠️ Application Settings</h5>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-0">Maintenance Mode</h6>
                            <small class="text-secondary">Disable website access for visitors</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Public Registration</h6>
                            <small class="text-secondary">Allow new users to register</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" checked>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>